$(function () {
    "use strict";

    $(".sniper-loader").hide();

    $("#scheduleDate").flatpickr({
        enableTime: true,
        dateFormat: "Y-m-d",
    });

    $("#scheduleTime").flatpickr({
        enableTime: true,
        noCalendar: true,
        time_24hr: true,
        dateFormat: "H:i",
    });

    let courseTags = $("#courseTags").val();
    courseTags = courseTags ? JSON.parse(courseTags) : "";

    $(".js-example-basic-single").select2({
        placeholder: `${selectInstructor}`,
        width: "100%",
    });

    $(".instructor-list").select2({
        placeholder: `${selectInstructor}`,
        width: "100%",
        allowClear: true, // Ensures you can clear the selected values
        closeOnSelect: false,
    });

    $(".level-list").select2({
        placeholder: `${selectLevel}`,
        width: "100%",
    });
    $(".language-list").select2({
        placeholder: `${selectLanguage}`,
        width: "100%",
        dropdownAutoWidth: true,
        multiple: true,
        width: "100%",
        height: "30px",
        allowClear: true,
    });
    $(".zone-list").select2({
        placeholder: `${selectTimezone}`,
        width: "100%",
    });
    $("#courseCategory").select2({
        placeholder: `${selectCategory}`,
        width: "100%",
    });
    $("#subject").select2({
        placeholder: `${selectSubject}`,
        width: "100%",
    });

    const $organizationSelect = $("select.organization-list");
    const $instructorSelect = $("#instructorOption");

    function filterInstructorsByOrganization() {
        if (!$instructorSelect.length) {
            return;
        }

        const selectedOrg = ($organizationSelect.val() || "").toString();
        let selectionChanged = false;

        $instructorSelect.find("option").each(function () {
            const $option = $(this);
            const optionVal = ($option.val() || "").toString();

            if (!optionVal || $option.prop("disabled") && !$option.data("organization-id")) {
                return;
            }

            const optionOrg = ($option.data("organization-id") ?? "").toString();
            const shouldShow = !selectedOrg || !optionOrg || optionOrg === selectedOrg;

            $option.prop("disabled", !shouldShow).toggleClass("hidden", !shouldShow);

            if (!shouldShow && $option.is(":selected")) {
                $option.prop("selected", false);
                selectionChanged = true;
            }
        });

        if ($instructorSelect.hasClass("select2-hidden-accessible")) {
            $instructorSelect.trigger("change.select2");
        } else {
            $instructorSelect.trigger("change");
        }

        if (selectionChanged) {
            // For select2, ensure UI updates after deselection
            setTimeout(() => $instructorSelect.trigger("change.select2"), 0);
        }
    }

    filterInstructorsByOrganization();
    $organizationSelect.on("change", filterInstructorsByOrganization);

    // ==================  add-faq ;

    $(document).on("click", ".add-faq", function () {
        let key = $(this).closest(".faq-item").find(".faq-area").data("length");
        key++;
        $(".faq-area").append(
            ` <div class="flex gap-4">
                <div class="grow flex flex-col gap-2">
                    <input type="text" placeholder="${FaqQuestion}" name="faqs[${key}][title]" class="form-input">
                    <textarea name="faqs[${key}][answer]" placeholder="${FaqAnswer}" class="form-input summernote"></textarea>
                </div>
                <button type="button" class="btn-icon btn-danger-icon-light shrink-0 delete-btn">
                    <i class="ri-delete-bin-line text-inherit"></i>
                </button>
            </div>
         `
        );
        $(this).closest(".faq-item").find(".faq-area").data("length", key);
    });

    $(document).on("click", ".add-outcomes", function () {
        let key = $(this)
            .closest(".outcome-item")
            .find(".outcomes-area")
            .data("length");
        key++;
        $(".outcomes-area").append(
            ` <div class="flex gap-4">
                <div class="grow flex flex-col gap-2 relative">
                    <input type="text" placeholder="${courseOutcome}" id="searchInput" data-search-type="outcomes" autocomplete="off" name="outcomes[${key}][title]" class="form-input outcomes search-suggestion">
                     <div class="search-show"></div>
                </div>
                <button type="button" class="btn-icon btn-danger-icon-light shrink-0 delete-btn">
                    <i class="ri-delete-bin-line text-inherit"></i>
                </button>
            </div>
         `
        );
        $(this)
            .closest(".outcome-item")
            .find(".outcomes-area")
            .data("length", key);
    });

    // ==================  add-requirement ;

    $(document).on("click", ".delete-btn", function (e) {
        let self = $(this);
        if ($(self).data("id")) {
            let id = $(self).data("id");
            let key = $(self).data("key");
            let action = baseUrl + "/course/delete-information";
            $.ajax({
                url: action,
                method: "GET",
                data: {
                    id: id,
                    key: key,
                },
                dataType: "json",
                success: function (data) {
                    if (data.status == "success") {
                        $(self).parent().remove();
                    }
                },
                error: function (data) {
                    Command: toastr["error"](`Not Found`);
                },
            });
        } else {
            $(this).parent().remove();
        }
    });

    // ==================  add-requirement ;

    $(document).on("click", ".add-requirement", function () {
        let key = $(this)
            .closest(".requirement-item")
            .find(".requirement-area")
            .data("length");
        key++;
        $(".requirement-area").append(
            ` <div class="flex gap-4">
                <div class="grow flex flex-col gap-2 relative">
                    <input type="text" placeholder="${courseRequirement}" id="searchInput" autocomplete="off" data-search-type="requirement" name="requirements[${key}][title]" class="form-input requirement search-suggestion">
                     <div class="search-show"></div>
                </div>
                <button type="button" class="btn-icon btn-danger-icon-light shrink-0 delete-btn">
                    <i class="ri-delete-bin-line text-inherit"></i>
                </button>
            </div>
         `
        );
        $(this)
            .closest(".requirement-item")
            .find(".requirement-area")
            .data("length", key);
    });

    $(".tag-list").select2({
        placeholder: `${selectCourseTag}`,
        width: "100%",
        ajax: {
            url: baseUrl + "/course/tag-search",
            dataType: "json",
            width: "element",
            delay: 250,
            data: function (params) {
                return {
                    q: params.term, // search term
                    page: params.page,
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.items,
                    pagination: {
                        more: params.page * 30 < data.total_count,
                    },
                };
            },
        },
        language: {
            noResults: function () {
                return `<label for="courseTagButton" class="btn b-solid btn-primary-solid btn-sm my-2">${addNewTag}</label>`;
            },
        },
        escapeMarkup: function (markup) {
            return markup;
        },
        minimumInputLength: 1,
        templateResult: formatRepo,
        templateSelection: formatRepoSelection,
    });

    function formatRepo(repo) {
        if (repo.loading) {
            return repo.text;
        }
        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__title'></div>" +
                "</div>" +
                "</div>" +
                "</div>"
        );
        $container.find(".select2-result-repository__title").text(repo.name);
        return $container;
    }

    function formatRepoSelection(repo) {
        return repo.name || repo.text || repo.id;
    }

    if (courseTags !== "") {
        $.each(courseTags, function (index, data) {
            var newOption = new Option(data.name, data.id, true, true);
            setTimeout(() => {
                $(
                    ".tag-list  ul.select2-selection__rendered li span.select2-selection__choice__display"
                )
                    .eq(index)
                    .text(`${data.name}`);
            }, 300);

            $(".tag-list").append(newOption).trigger("change");
        });
    }

    //============chapter sortable js

    const chapterListElement = document.getElementById("chapterList");
    if (chapterListElement) {
        new Sortable(chapterListElement, {
            animation: 150,
            ghostClass: "bg-primary-important",
            handle: ".dragable-btn",
            onSort: function (ui) {
                let item = $(ui.from).find(".chapter-item");
                let action = baseUrl + "/course/chapter-sorted";
                sortableAjax(action, item);
            },
        });
    }

    //============ Topic sortable js

    const topicList = document.querySelectorAll(".topicList");
    $.each(topicList, function (key, topic) {
        new Sortable(topic, {
            animation: 150,
            ghostClass: "bg-primary-important",
            onSort: function (ui) {
                let item = $(ui.from).find(".topic-item");
                let action = baseUrl + "/course/topic-sorted";
                sortableAjax(action, item);
            },
        });
    });

    //=================== Add Chapter

    $(document).on("click", ".add-chapter", function () {
        $("#model-header").html(addChapter);
        $("#modal-btn").html(saveText);
        $("#chapterId").val("");
        $("#chapterTitle").val("");
    });

    //====================== Edit Chapter

    $(document).on("click", ".edit-chapter", function () {
        let action = $(this).data("action");
        $("#model-header").html(`${editChapter}`);
        $("#modal-btn").html("Update");
        $.ajax({
            url: action,
            method: "GET",
            dataType: "json",
            success: function (data) {
                if (data.status == "success") {
                    $("#chapterId").val(`${data.data.id}`);
                    $("#chapterTitle").val(`${data.data.title}`);
                }
            },
            error: function (data) {
                Command: toastr["error"](`Not Found`);
            },
        });
    });

    //==================== Topic Type List

    $(document).on("change", ".topic-type-list", function (e) {
        let type = $(this).val();
        let action = baseUrl + "/course/chapter-topic-type/" + type;
        let courseId = $(".courseId").val();
        let topicId = "";
        let chapterId = "";
        let action_type = "";
        let fieldDatas = {
            course_id: courseId,
            topic_id: topicId,
            chapter_id: chapterId,
            action_type: action_type,
        };

        let locationContent = $(".form-field-area");
        appendData(action, locationContent, fieldDatas);
    });

    //======================= topic-edit

    $(document).on("click", ".topic-edit", function () {
        let topicId = $(this).data("topic-id");
        let topicType = $(this).data("topic-type");
        let chapterId = $(this).data("chapter-id");
        let action = baseUrl + "/course/chapter-topic-type/" + topicType;
        let courseId = $(".courseId").val();
        $("#topic-header-modal").html(`${editTopic}`);
        $("#topicTypeList").hide();

        let fieldDatas = {
            course_id: courseId,
            topic_id: topicId,
            chapter_id: chapterId,
            action_type: "edit",
        };
        let locationContent = $(".form-field-area");
        appendData(action, locationContent, fieldDatas);
    });

    //====================   add-topic-form

    $(document).on("click", ".add-topic-form", function () {
        $(".form-field-area").html("");
        $("#topic-header-modal").html(`${addNewTopic}`);
        $("#topicTypeList").show();
        $(".topic-type-list").val("");
    });

    //=====================  add-question

    $(document).on("click", ".add-question", function (e) {
        e.preventDefault();
        e.stopPropagation();

        let quizId = $(this).data("id");
        $("#quizId").val(quizId);
        $(".answer-list-area").html("");
        
        // Initialise le modal Flowbite s'il n'est pas déjà initialisé
        const modalElement = document.getElementById("editQuiz");
        if (modalElement) {
            initFlowbiteModal("editQuiz");
            
            // Ouvre le modal manuellement après initialisation
            setTimeout(function() {
                try {
                    if (typeof Flowbite !== 'undefined' && Flowbite.Modal) {
                        const modalInstance = Flowbite.Modal.getInstance(modalElement) || new Flowbite.Modal(modalElement);
                        modalInstance.show();
                    } else {
                        // Fallback: afficher le modal manuellement
                        $(modalElement).removeClass('hidden').addClass('flex');
                    }
                } catch(err) {
                    // Fallback: afficher le modal manuellement
                    $(modalElement).removeClass('hidden').addClass('flex');
                }
            }, 50);
        }
    });

    $(document).on("submit", "#editQuiz form", function (e) {
        // Formulaire soumis
    });

    $(document).on("change", ".quiz-type-list", function () {
        let ansList = $(".answer-list-area").html("");
        let quizType = $(this).val();
        if (quizType == "multiple-choice" || quizType == "single-choice") {
            $(ansList).html(`<div class="mt-10">
                <button type="button" class="btn b-solid btn-primary-solid addQuizAns" data-quiztype="${quizType}">${addAnswer}</button>
                <ul class="flex flex-col gap-2 mt-5 quiz-ans-container" data-length="1">
                    <li class="border border-input-border rounded-lg p-2 removeable-parent">
                        <div class="flex gap-2 relative">
                            <textarea name="answers[0][name]" placeholder="${answerOption}" id="searchInput" data-search-type="answer" class="form-input search-suggestion" rows="1"></textarea>
                            
                            <button type="button"
                                class="btn b-outline btn-danger-outline btn-sm max-h-10 remove-parent-button">
                                <i class="ri-close-line text-inherit text-[13px]"></i>
                            </button>
                            <div class="search-show"></div>
                        </div>
                        <div class="leading-none flex items-center gap-2 mt-2">
                            <label for="correntans1" class="inline-flex items-center cursor-pointer">
                                ${
                                    quizType == "multiple-choice"
                                        ? '<input type="checkbox" id="correntans1" name="answers[0][correct]" class="appearance-none peer"> <div class="switcher switcher-primary-solid"></div>'
                                        : '<input type="radio" id="correntans1" name="answers[0][correct]" class="radio radio-primary question-type-single">'
                                }
                            
                            </label>
                            <div class="text-gray-500 dark:text-dark-text font-medium inline-block">${checkIfCorrect}</div>
                        </div>
                    </li>
                </ul>
            </div>`);
        } else if (quizType == "fill-in-blank") {
            $(ansList).html(`
            <div class="mt-10 mb-11">
                <label for="quiz-grade" class="form-label">${writeCorrectWord} (_______).</label>
                <input type="text" class="form-input choices-input" name=answers[]" >
            </div>`);
            choicesInput();
        }
    });

    //======================= add quiz ans

    $(document).on("click", ".addQuizAns", function () {
        let quiztype = $(this).data("quiztype");
        let index = $(this).parent().find(".quiz-ans-container").data("length");
        index++;
        $(".quiz-ans-container").append(`
            <li class="border border-input-border rounded-lg p-2 removeable-parent">
                <div class="flex gap-2 relative">
                    <textarea name="answers[${index}][name]" placeholder="${answerOption}" id="searchInput" data-search-type="answer" class="form-input search-suggestion" rows="1"></textarea>
                    <button type="button"
                        class="btn b-outline btn-danger-outline btn-sm max-h-10 remove-parent-button">
                        <i class="ri-close-line text-inherit text-[13px]"></i>
                    </button>
                  <div class="search-show"></div>
                </div>
                <div class="leading-none flex items-center gap-2 mt-2">
                    <label for="correntans${index}" class="inline-flex items-center cursor-pointer">
                        ${
                            quiztype == "multiple-choice"
                                ? `<input type="checkbox" id="correntans${index}" name="answers[${index}][correct]" class="appearance-none peer"> <div class="switcher switcher-primary-solid"></div>`
                                : `<input type="radio" id="correntans${index}" name="answers[${index}][correct]" class="radio radio-primary question-type-single">`
                        }
                    </label>
                    <div class="text-gray-500 dark:text-dark-text font-medium inline-block">Check if this is Correct</div>
                </div>
            </li>
         `);
        $(this).parent().find(".quiz-ans-container").data("length", index);
    });

    //======================= choices js

    function choicesInput() {
        const choiseInput = document.querySelectorAll(".choices-input");
        choiseInput.forEach((input) => {
            var example = new Choices(input, {
                removeItemButton: true,
                maxItemCount: 3,
                duplicateItemsAllowed: false,
                allowHTML: true,
                searchEnabled: true,
            });
        });
    }

    //================ delete pareent button

    $(document).on("click", ".remove-parent-button", function () {
        $(this).parent().parent().remove();
    });

    //============== view question

    $(document).on("click", ".view-question", function (e) {
        e.preventDefault();
        e.stopPropagation();
        
        let quizId = $(this).data("id");
        let action = baseUrl + "/quizzes/quiz-question/" + quizId;
        let locationContent = $("#questionItem");
        appendData(action, locationContent);
        
        // Initialise le modal Flowbite s'il n'est pas déjà initialisé
        const modalElement = document.getElementById("questionViewList");
        if (modalElement) {
            initFlowbiteModal("questionViewList");
            
            // Ouvre le modal manuellement après initialisation
            setTimeout(function() {
                try {
                    if (typeof Flowbite !== 'undefined' && Flowbite.Modal) {
                        const modalInstance = Flowbite.Modal.getInstance(modalElement) || new Flowbite.Modal(modalElement);
                        modalInstance.show();
                    } else {
                        // Fallback: afficher le modal manuellement
                        $(modalElement).removeClass('hidden').addClass('flex');
                    }
                } catch(err) {
                    // Fallback: afficher le modal manuellement
                    $(modalElement).removeClass('hidden').addClass('flex');
                }
            }, 50);
        }
    });
    
    // Fonction pour initialiser les modals Flowbite
    function initFlowbiteModal(modalId) {
        const modalElement = document.getElementById(modalId);
        if (!modalElement) {
            return false;
        }
        
        // Vérifie si Flowbite est disponible
        if (typeof Flowbite === 'undefined' || !Flowbite.Modal) {
            return false;
        }
        
        // Vérifie si le modal est déjà initialisé
        try {
            let existingInstance = null;
            try {
                existingInstance = Flowbite.Modal.getInstance(modalElement);
            } catch (e) {
                // L'instance n'existe pas encore
            }
            
            if (!existingInstance) {
                // Initialise le modal s'il n'est pas déjà initialisé
                try {
                    new Flowbite.Modal(modalElement, {
                        placement: 'center',
                        backdrop: 'dynamic',
                        backdropClasses: 'bg-gray-900 bg-opacity-50 dark:bg-opacity-80 fixed inset-0 z-modal-backdrop',
                        closable: true
                    });
                    return true;
                } catch (err) {
                    // Si l'initialisation échoue, on ignore l'erreur
                    return false;
                }
            }
            return true;
        } catch (e) {
            return false;
        }
    }
    
    // Gestion des boutons de fermeture des modals
    $(document).on("click", "[data-modal-hide='editQuiz']", function(e) {
        e.preventDefault();
        const modalElement = document.getElementById("editQuiz");
        if (modalElement) {
            try {
                if (typeof Flowbite !== 'undefined' && Flowbite.Modal) {
                    const modalInstance = Flowbite.Modal.getInstance(modalElement);
                    if (modalInstance) {
                        modalInstance.hide();
                    } else {
                        $(modalElement).addClass('hidden').removeClass('flex');
                    }
                } else {
                    $(modalElement).addClass('hidden').removeClass('flex');
                }
            } catch(err) {
                $(modalElement).addClass('hidden').removeClass('flex');
            }
        }
    });
    
    $(document).on("click", "[data-modal-hide='questionViewList']", function(e) {
        e.preventDefault();
        const modalElement = document.getElementById("questionViewList");
        if (modalElement) {
            try {
                if (typeof Flowbite !== 'undefined' && Flowbite.Modal) {
                    const modalInstance = Flowbite.Modal.getInstance(modalElement);
                    if (modalInstance) {
                        modalInstance.hide();
                    } else {
                        $(modalElement).addClass('hidden').removeClass('flex');
                    }
                } else {
                    $(modalElement).addClass('hidden').removeClass('flex');
                }
            } catch(err) {
                $(modalElement).addClass('hidden').removeClass('flex');
            }
        }
    });
    
    // Initialise les modals au chargement de la page
    $(document).ready(function() {
        // Attendre que Flowbite soit chargé
        setTimeout(function() {
            initFlowbiteModal("editQuiz");
            initFlowbiteModal("questionViewList");
        }, 200);
    });

    //============== Edit question

    $(document).on("click", ".edit-question", function () {
        let action = $(this).data("action");
        let locationContent = $("#questionItem");
        appendData(action, locationContent);
    });

    function updateVideoSourceField() {
        const $select = $("#source-type-select");
        let selectedValue = $select.val();
        
        // Si c'est un Select2, récupérer la valeur différemment
        if ($select.hasClass('select2-hidden-accessible')) {
            selectedValue = $select.val() || ($select.select2 && $select.select2('val'));
        }
        
        // Si aucune valeur n'est sélectionnée, ne rien faire
        if (!selectedValue || selectedValue === '' || selectedValue === null) {
            return;
        }
        
        const embedUrl = typeof embedVideoUrl !== 'undefined' ? embedVideoUrl : 'Embed Video url';
        const uploadText = typeof uploadFileText !== 'undefined' ? uploadFileText : 'Upload File';
        const required = typeof requiredText !== 'undefined' ? requiredText : 'This field is required';
        
        // Sauvegarder le nom du fichier vidéo existant et sa source avant de remplacer le HTML
        let savedExistingVideoName = $("#existing-short-video").val();
        let savedExistingVideoSrc = $("#courseVideoFile").data('existing-video-src');
        let savedExistingVideoHtml = $("#existing-video-preview-container").html();
        
        if (!savedExistingVideoSrc && !savedExistingVideoHtml) {
            const existingVideoContainer = $("#courseVideoFile .existing-video-preview, #courseVideoFile .video");
            if (existingVideoContainer.length > 0) {
                savedExistingVideoSrc = existingVideoContainer.find('video source').attr('src');
                savedExistingVideoHtml = existingVideoContainer.html();
            }
        }
        
        if (!savedExistingVideoName) {
            savedExistingVideoName = $("#existing-short-video").val();
        }
        
        if (selectedValue !== "local") {
            // Sauvegarder les données de la vidéo existante avant de changer
            if (savedExistingVideoSrc) {
                $("#courseVideoFile").data('existing-video-src', savedExistingVideoSrc);
            }
            if (savedExistingVideoHtml) {
                $("#courseVideoFile").data('existing-video-html', savedExistingVideoHtml);
            }
            if (savedExistingVideoName) {
                $("#courseVideoFile").data('existing-video-name', savedExistingVideoName);
            }
            $("#courseVideoFile").html(`
              <label class="form-label">${embedUrl}</label>  
              <input type="text" id="v-url" class="form-input" placeholder="${embedUrl}" name="demo_url" value="" autocomplete="off" />
             `);
        } else {
            
            // Utiliser les données sauvegardées ou chercher dans le HTML actuel
            let existingVideoSrc = savedExistingVideoSrc || $("#courseVideoFile").data('existing-video-src');
            let existingVideoHtml = savedExistingVideoHtml || $("#courseVideoFile").data('existing-video-html');
            let existingVideoName = savedExistingVideoName || $("#courseVideoFile").data('existing-video-name');
            
            if (!existingVideoSrc && !existingVideoHtml) {
                const existingVideoContainer = $("#courseVideoFile .existing-video-preview, #courseVideoFile .video");
                if (existingVideoContainer.length > 0) {
                    existingVideoSrc = existingVideoContainer.find('video source').attr('src');
                    existingVideoHtml = existingVideoContainer.html();
                }
            }
            
            if (!existingVideoName) {
                existingVideoName = $("#existing-short-video").val();
            }
            
            // Extraire le nom du fichier depuis la source si nécessaire
            if (existingVideoSrc && !existingVideoName) {
                const match = existingVideoSrc.match(/\/([^\/]+)$/);
                if (match) {
                    existingVideoName = match[1];
                }
            }
            
            let existingVideoPreviewHtml = '';
            if (existingVideoHtml) {
                existingVideoPreviewHtml = `<div id="existing-video-preview-container" class="existing-video-preview mt-4">${existingVideoHtml}</div>`;
            } else if (existingVideoSrc) {
                existingVideoPreviewHtml = `
                    <div id="existing-video-preview-container" class="existing-video-preview mt-4">
                        <label class="form-label mb-2">${typeof videoPreviewText !== 'undefined' ? videoPreviewText : 'Aperçu de la vidéo actuelle'}:</label>
                        <video width="320" height="240" controls class="border border-gray-300 rounded-md">
                            <source src="${existingVideoSrc}">
                        </video>
                    </div>
                `;
            }
            
            let hiddenInputHtml = '';
            if (existingVideoName) {
                hiddenInputHtml = `<input type="hidden" name="existing_short_video" value="${existingVideoName}" id="existing-short-video">`;
            }
            
            $("#courseVideoFile").html(
                `<label class="form-label">${uploadText} <span class="text-danger" title="${required}"><b>*</b></span></label>
                <div class="border border-input-border rounded-md px-2 py-1.5">
                    <input type="file" id="v-url" class="w-full video-file-input" name="short_video" accept="video/mp4,video/mov,video/ogg,video/quicktime,video/flv,video/x-matroska,video/webm"> 
                </div>
                ${hiddenInputHtml}
                <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Formats acceptés: MP4, MOV, OGG, FLV, MKV, WEBM (taille max: 50 MB)
                </div>
                <span class="text-danger error-text short_video_err"></span>
                ${existingVideoPreviewHtml}
                <div id="video-preview-container" class="mt-4 hidden">
                    <label class="form-label mb-2">${typeof videoPreviewText !== 'undefined' ? videoPreviewText : 'Aperçu de la nouvelle vidéo'}:</label>
                    <video id="video-preview" width="320" height="240" controls class="border border-gray-300 rounded-md">
                        Votre navigateur ne supporte pas la lecture de vidéos.
                    </video>
                </div>
                `
            );
            
            // Stocker les données de la vidéo existante dans des data attributes
            if (existingVideoSrc) {
                $("#courseVideoFile").data('existing-video-src', existingVideoSrc);
            }
            if (existingVideoHtml) {
                $("#courseVideoFile").data('existing-video-html', existingVideoHtml);
            }
            if (existingVideoName) {
                $("#courseVideoFile").data('existing-video-name', existingVideoName);
            }
            
            // Réinitialiser le gestionnaire d'aperçu vidéo
            initVideoPreviewHandler();
            
        }
    }

    // Fonction pour initialiser le gestionnaire d'événements
    function initVideoSourceHandler() {
        const $select = $("#source-type-select");
        if ($select.length) {
            // Détacher les anciens gestionnaires pour éviter les doublons
            $select.off("change.videoSource select2:select.videoSource select2:change.videoSource");
            
            // Initialiser Select2 si ce n'est pas déjà fait
            if (!$select.hasClass('select2-hidden-accessible')) {
                $select.select2({
                    width: "100%"
                });
            }
            
            // Attacher les gestionnaires d'événements
            $select.on("change.videoSource", function() {
                updateVideoSourceField();
            });
            
            // Gérer aussi l'événement Select2 si disponible
            $select.on("select2:select.videoSource", function() {
                updateVideoSourceField();
            });
            
            // Événement select2:change (alternative)
            $select.on("select2:change.videoSource", function() {
                updateVideoSourceField();
            });
            
            // Initialiser le champ si une valeur est déjà sélectionnée
            if ($select.val()) {
                updateVideoSourceField();
            }
        }
    }

    // Fonction pour initialiser le gestionnaire d'aperçu vidéo
    function initVideoPreviewHandler() {
        $(document).off('change', '.video-file-input');
        $(document).on('change', '.video-file-input', function(e) {
            const file = e.target.files[0];
            const previewContainer = $('#video-preview-container');
            const preview = $('#video-preview');
            const existingPreviewContainer = $('#existing-video-preview-container');
            
            if (file) {
                // Vérifier que c'est bien un fichier vidéo
                if (file.type.startsWith('video/')) {
                    const videoURL = URL.createObjectURL(file);
                    preview.attr('src', videoURL);
                    previewContainer.removeClass('hidden');
                    // Masquer l'aperçu de la vidéo existante quand une nouvelle est sélectionnée
                    if (existingPreviewContainer.length > 0) {
                        existingPreviewContainer.addClass('hidden');
                    }
                } else {
                    alert('Veuillez sélectionner un fichier vidéo valide.');
                    $(this).val('');
                    previewContainer.addClass('hidden');
                    // Réafficher l'aperçu de la vidéo existante si elle existe
                    if (existingPreviewContainer.length > 0) {
                        existingPreviewContainer.removeClass('hidden');
                    }
                }
            } else {
                // Si aucun fichier n'est sélectionné, masquer l'aperçu de la nouvelle vidéo
                previewContainer.addClass('hidden');
                preview.attr('src', '');
                // Libérer l'URL de l'objet pour éviter les fuites mémoire
                const oldSrc = preview.attr('src');
                if (oldSrc && oldSrc.startsWith('blob:')) {
                    URL.revokeObjectURL(oldSrc);
                }
                // Réafficher l'aperçu de la vidéo existante si elle existe
                if (existingPreviewContainer.length > 0) {
                    existingPreviewContainer.removeClass('hidden');
                }
            }
        });
    }

    // Fonction pour sauvegarder la vidéo existante au chargement
    function saveExistingVideoOnLoad() {
        const existingVideoContainer = $("#courseVideoFile .existing-video-preview, #courseVideoFile .video");
        if (existingVideoContainer.length > 0) {
            const existingVideoSrc = existingVideoContainer.find('video source').attr('src');
            const existingVideoHtml = existingVideoContainer.html();
            const existingVideoName = $("#existing-short-video").val();
            
            if (existingVideoSrc) {
                $("#courseVideoFile").data('existing-video-src', existingVideoSrc);
            }
            if (existingVideoHtml) {
                $("#courseVideoFile").data('existing-video-html', existingVideoHtml);
            }
            if (existingVideoName) {
                $("#courseVideoFile").data('existing-video-name', existingVideoName);
            }
        }
    }

    // Utiliser une délégation d'événements globale pour capturer tous les changements
    // Cela fonctionne même si le select n'existe pas encore dans le DOM
    $(document).on('change', '#source-type-select', function(e) {
        e.preventDefault();
        e.stopPropagation();
        updateVideoSourceField();
    });
    
    // Handler pour Select2 spécifiquement
    $(document).on('select2:select select2:change', '#source-type-select', function(e) {
        e.preventDefault();
        e.stopPropagation();
        // Déclencher aussi l'événement change pour utiliser le handler direct ci-dessus
        $(this).trigger('change');
    });
    
    // Handler direct et simple pour le changement de source vidéo (comme l'ancien code)
    // Ce handler fonctionne immédiatement dès qu'on change la sélection
    $(document).on('change', '#source-type-select', function() {
        const selectedType = $(this).val();
        const embedUrl = typeof embedVideoUrl !== 'undefined' ? embedVideoUrl : 'Embed Video url';
        const uploadText = typeof uploadFileText !== 'undefined' ? uploadFileText : 'Upload File';
        const required = typeof requiredText !== 'undefined' ? requiredText : 'This field is required';
        
        if (selectedType && selectedType !== '' && selectedType !== null) {
            if (selectedType !== "local") {
                // Youtube ou Vimeo - afficher le champ URL
                $("#courseVideoFile").html(`
                    <label class="form-label">${embedUrl} <span class="text-danger" title="${required}"><b>*</b></span></label>
                    <input type="url" class="form-input" placeholder="${embedUrl}" name="demo_url" value="" autocomplete="off" />
                    <span class="text-danger error-text demo_url_err"></span>
                `);
            } else {
                // Local - afficher le champ d'upload
                $("#courseVideoFile").html(`
                    <label class="form-label">${uploadText} <span class="text-danger" title="${required}"><b>*</b></span></label>
                    <div class="border border-input-border rounded-md px-2 py-1.5">
                        <input type="file" id="v-url" class="w-full video-file-input" name="short_video" accept="video/mp4,video/mov,video/ogg,video/quicktime,video/flv,video/x-matroska,video/webm">
                    </div>
                    <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Formats acceptés: MP4, MOV, OGG, FLV, MKV, WEBM (taille max: 50 MB)
                    </div>
                    <span class="text-danger error-text short_video_err"></span>
                    <div id="video-preview-container" class="mt-4 hidden">
                        <label class="form-label mb-2">Aperçu de la nouvelle vidéo:</label>
                        <video id="video-preview" width="320" height="240" controls class="border border-gray-300 rounded-md">
                            Votre navigateur ne supporte pas la lecture de vidéos.
                        </video>
                    </div>
                `);
                // Réinitialiser le gestionnaire d'aperçu vidéo
                setTimeout(function() {
                    initVideoPreviewHandler();
                }, 100);
            }
        }
    });
    
    // Initialiser immédiatement
    initVideoSourceHandler();
    initVideoPreviewHandler();
    saveExistingVideoOnLoad();
    
    // Réinitialiser après un court délai pour s'assurer que Select2 est prêt
    setTimeout(function() {
        initVideoSourceHandler();
        initVideoPreviewHandler();
        saveExistingVideoOnLoad();
    }, 300);
    
    // Réinitialiser après un délai plus long pour être sûr que tout est chargé
    setTimeout(function() {
        initVideoSourceHandler();
    }, 1000);
    
    // Observer les changements de visibilité du fieldset Basic pour réinitialiser le handler
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'style') {
                const fieldset = mutation.target;
                if ($(fieldset).hasClass('fieldset') && $(fieldset).is(':visible')) {
                    if ($(fieldset).find('#source-type-select').length) {
                        setTimeout(initVideoSourceHandler, 100);
                    }
                }
            }
        });
    });
    
    // Observer tous les fieldsets
    $(document).ready(function() {
        $('.fieldset').each(function() {
            observer.observe(this, { attributes: true, attributeFilter: ['style', 'class'] });
        });
    });

    // =========== appendData

    function appendData(action, locationContent, fieldDatas = null) {
        $.ajax({
            url: action,
            method: "GET",
            data: fieldDatas,
            dataType: "json",
            beforeSend: function () {
                $(".sniper-loader").show();
            },
            success: function (data) {
                if (data.status == "success") {
                    $(locationContent).html(data.data);
                    $(".sniper-loader").hide();
                }
            },
            error: function (data) {
                Command: toastr["error"](`Not Found`);
            },
        });
    }

    // ============ sortableAjax

    function sortableAjax(action, item) {
        let itemIds = [];
        $.each(item, function (key, val) {
            let id = $(val).data("item-id");
            itemIds.push(id);
        });
        $.ajax({
            url: action,
            method: "GET",
            data: {
                itemIds: itemIds,
            },
            dataType: "json",
            success: function (data) {
                if (data.status == "success")
                    Command: toastr["success"](`${data.data}`);
            },
            error: function (data) {
                Command: toastr["error"](`Not Found`);
            },
        });
    }

    $(document).on("click", ".question-type-single", function () {
        $(".question-type-single").not(this).prop("checked", false);
        $(this).prop("checked", true);
    });

    $(document).on("change", ".course-price-cal", function () {
        let self = $(this);
        let price = self.val();

        let platformFee = $("#platform_fee").val();
        var x = Number(platformFee);
        platformFee = parseInt(platformFee, 10);
        price = Number(price);
        let totalPrice = x + price;
        let totalPriceValue = self
            .parent()
            .parent()
            .find("#total_price")
            .val(totalPrice);
    });

    function calculateSum() {
        let total = 0;
        $(".percentage-calculate").each(function () {
            const value = parseFloat($(this).val()) || 0;
            total += value;
        });

        if (100 < total) {
            alert("warning! You value is gether thant 100");
        }
    }
    $(document).on("input", ".percentage-calculate", calculateSum);
});
