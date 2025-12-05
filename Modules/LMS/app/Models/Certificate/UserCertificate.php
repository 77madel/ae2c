<?php

namespace Modules\LMS\Models\Certificate;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Models\User;

class UserCertificate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'downloaded_at' => 'datetime',
        'certificated_date' => 'date',
        'signatures' => 'array',
    ];

    /**
     * Vérifier si le certificat a déjà été téléchargé
     */
    public function isDownloaded(): bool
    {
        return !is_null($this->downloaded_at);
    }

    /**
     * Marquer le certificat comme téléchargé
     */
    public function markAsDownloaded(): void
    {
        $attributes = [
            'downloaded_at' => now(),
        ];

        if (Schema::hasColumn($this->getTable(), 'download_ip')) {
            $attributes['download_ip'] = request()->ip();
        }

        if (Schema::hasColumn($this->getTable(), 'download_user_agent')) {
            $attributes['download_user_agent'] = request()->userAgent();
        }

        if (Schema::hasColumn($this->getTable(), 'download_count')) {
            $attributes['download_count'] = ($this->download_count ?? 0) + 1;
        }

        $this->forceFill($attributes)->save();
    }

    /**
     * Get the signatures collection.
     */
    public function signatureCollection(): \Illuminate\Support\Collection
    {
        return collect($this->signatures ?? []);
    }

    /**
     * Check if the certificate already has a signature for the given role.
     */
    public function hasSignatureForRole(string $role): bool
    {
        return $this->signatureCollection()->firstWhere('role', $role) !== null;
    }

    /**
     * Append a new signature to the certificate.
     */
    public function addSignature(array $signature): void
    {
        $signatures = $this->signatureCollection();
        $signatures->push($signature);

        $this->forceFill(['signatures' => $signatures->values()])->save();
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec le cours
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
