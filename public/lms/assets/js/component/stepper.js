// "use strict";

// const stepperStepButton = document.querySelectorAll(".stepper-step-btn");
// const prevStepButton = document.querySelector(".prev-step-btn");
// const nextStepButton = document.querySelector(".next-step-btn");
// const stepperMenu = document.querySelector(".stepper-menu");
// const fieldsets = document.querySelectorAll(".fieldset");
// let scrollLeftValue;
// let isDragging = false;

// // Initialiser l'affichage des fieldsets au chargement
// if (fieldsets.length > 0) {
//     fieldsets.forEach((fieldset, index) => {
//         if (index === 0) {
//             fieldset.classList.add("!block");
//         } else {
//             fieldset.classList.remove("!block");
//             fieldset.style.display = "none";
//         }
//     });
// }
// // FOR FORM
// const prevFormButton = document.querySelectorAll(".prev-form-btn");
// const nextFormButton = document.querySelectorAll(".next-form-btn");
// let current_fieldset, next_fieldset, previous_fieldset;

// // CLICK NEXT FORM BUTTON
// nextFormButton.forEach((nextBtn) => {
//     nextBtn.addEventListener("click", function () {
//         current_fieldset = this.closest(".fieldset");
//         next_fieldset = current_fieldset.nextElementSibling;
//         // Add Active Class
//         let form = $(this).closest("form");
//         let key = form.data("key");

//         let formData = new FormData(form[0]);
//         formData.append("form_key", key);
//         let skill = form.find("input[name=hidden-skills").val();
//         if (typeof skill != "undefined") {
//             formData.append("skills", skill);
//         }
//         let action = form.attr("action");
//         $.ajax({
//             url: action,
//             method: "POST",
//             data: formData,
//             dataType: "json",
//             cache: false,
//             contentType: false,
//             processData: false,
//             success: function (res) {
//                 if (res.status == "error") {
//                     logErrorMsg(res.data);
//                     if (res.data?.course_id) {
//                         Command: toastr["error"](`${res.data.course_id}`);
//                     }
//                 } else if (res.status == "success") {
//                     if (
//                         res.hasOwnProperty("menu_type") &&
//                         res.menu_type == "bundle"
//                     ) {
//                         $(".bundleId").val(res.bundle_id);
//                     } else {
//                         $('input[name="hidden-skills"]').val("");
//                         $(".courseId").val(res.course_id);
//                         if (res.key == "pricing") {
//                             $("#pricingId").val(res.price_id);
//                         }
//                     }

//                     if (res.hasOwnProperty("message")) {
//                         Command: toastr["success"](`${res.message}`);
//                     }
//                     if (res.hasOwnProperty("url")) {
//                         location.replace(`${res.url}`);
//                     }

//                     nextFieldSet(
//                         stepperStepButton,
//                         fieldsets,
//                         next_fieldset,
//                         current_fieldset
//                     );
//                 }
//             },

//             error: function (data) {
//                 // Error handling
//             },
//         });
//     });
// });

// // CLICK PREVIOUS FORM BUTTON
// prevFormButton.forEach((previousButton) => {
//     previousButton.addEventListener("click", function () {
//         current_fieldset = this.closest(".fieldset");
//         previous_fieldset = current_fieldset.previousElementSibling;
//         // Remove active class
//         nextFieldSet(
//             stepperStepButton,
//             fieldsets,
//             previous_fieldset,
//             current_fieldset
//         );
//     });
// });

// // SETTING STEPPER BUTTON VISIBILITY
// function buttonActivation() {
//     scrollLeftValue = Math.ceil(stepperMenu?.scrollLeft);
//     let scrollableWidth = stepperMenu?.scrollWidth - stepperMenu?.clientWidth;

//     if (prevStepButton) {
//         prevStepButton.style.display =
//             scrollableWidth > scrollLeftValue ? "block" : "none";
//     }

//     if (nextStepButton) {
//         nextStepButton.style.display =
//             scrollableWidth > scrollLeftValue ? "block" : "none";
//     }

//     if (prevStepButton) {
//         prevStepButton.style.display = scrollLeftValue > 0 ? "block" : "none";
//     }
// }

// nextStepButton?.addEventListener("click", () => {
//     stepperMenu.scrollLeft += 200;
//     buttonActivation();
// });

// prevStepButton?.addEventListener("click", () => {
//     stepperMenu.scrollLeft -= 200;
//     buttonActivation();
// });

// function stepActivation(currentStepperIndex) {
//     stepperStepButton.forEach((stepBtn) => {
//         stepBtn.classList.remove("active");
//     });
//     fieldsets.forEach((fieldset) => {
//         fieldset.classList.remove("!block");
//         fieldset.style.display = "none";
//     });

//     stepperStepButton[currentStepperIndex]?.classList.add("active");

//     if (fieldsets[currentStepperIndex]) {
//         fieldsets[currentStepperIndex].classList.add("!block");
//         fieldsets[currentStepperIndex].style.display = "block";
//     }
// }

// stepperStepButton.forEach((stepBtn, i) => {
//     stepBtn.addEventListener("click", () => {
//         stepActivation(i);
//     });
// });

// // STEPPER DRAGGING
// stepperMenu?.addEventListener("mousemove", (drag) => {
//     if (!isDragging) return;

//     if (stepperMenu) {
//         stepperMenu.scrollLeft -= drag.movementX;
//         stepperMenu.classList.add("dragging");
//     }
// });

// document.addEventListener("mouseup", () => {
//     isDragging = false;
//     stepperMenu?.classList.remove("dragging");
// });

// stepperMenu?.addEventListener("mousedown", () => {
//     isDragging = true;
// });
// window.onload = function () {
//     buttonActivation();

//     if (prevStepButton) {
//         prevStepButton.style.display = scrollLeftValue > 0 ? "block" : "none";
//     }

//     // Initialiser l'affichage : masquer tous les fieldsets sauf le premier
//     if (fieldsets.length > 0) {
//         fieldsets.forEach((fieldset, index) => {
//             if (index === 0) {
//                 fieldset.classList.add("!block");
//             } else {
//                 fieldset.classList.remove("!block");
//             }
//         });

//         // Activer le premier bouton du stepper
//         if (stepperStepButton.length > 0) {
//             stepperStepButton.forEach((btn, index) => {
//                 if (index === 0) {
//                     btn.classList.add("active");
//                 } else {
//                     btn.classList.remove("active");
//                 }
//             });
//         }
//     }
// };
// window.onresize = function () {
//     buttonActivation();

//     if (prevStepButton) {
//         prevStepButton.style.display = scrollLeftValue > 0 ? "block" : "none";
//     }
// };

// function nextFieldSet(
//     stepperStepButton,
//     fieldsets,
//     next_fieldset,
//     current_fieldset
// ) {
//     if (next_fieldset) {
//         stepperStepButton[
//             Array.from(fieldsets).indexOf(next_fieldset)
//         ].classList.add("active");

//         current_fieldset.classList.remove("!block");
//         current_fieldset.style.display = "none";

//         next_fieldset.classList.add("!block");
//         next_fieldset.style.display = "block";
//     }
// }

"use strict";
document.addEventListener("DOMContentLoaded", function() {
    const stepperStepButton = document.querySelectorAll(".stepper-step-btn");
    const prevStepButton = document.querySelector(".prev-step-btn");
    const nextStepButton = document.querySelector(".next-step-btn");
    const stepperMenu = document.querySelector(".stepper-menu");
    const fieldsets = document.querySelectorAll(".fieldset");
    let scrollLeftValue;
    let isDragging = false;

    // Fonction pour afficher un seul fieldset
    function showFieldset(index) {
        // Récupérer les fieldsets à jour à chaque fois
        const updatedFieldsets = document.querySelectorAll(".fieldset");
        const updatedStepperButtons = document.querySelectorAll(".stepper-step-btn");
        
        updatedFieldsets.forEach((fieldset, i) => {
            fieldset.classList.remove("show-fieldset", "!block", "active");
            fieldset.style.display = "none";
            if (i === index) {
                fieldset.classList.add("show-fieldset", "!block");
                fieldset.style.display = "block";
            }
        });
        
        updatedStepperButtons.forEach((btn, i) => {
            btn.classList.remove("active");
            if (i === index) {
                btn.classList.add("active");
            }
        });
    }

    // Initialisation : affiche le premier fieldset
    if (fieldsets.length > 0) {
        showFieldset(0);
    }

    let current_fieldset, next_fieldset, previous_fieldset;

    // Click sur les boutons du stepper (Basique, Programme, etc.)
    stepperStepButton.forEach((stepBtn, i) => {
        stepBtn.addEventListener("click", () => {
            showFieldset(i);
        });
    });

    function findSiblingFieldset(startFieldset, direction = "next") {
        if (!startFieldset) return null;
        let sibling = startFieldset;
        while (sibling) {
            sibling = direction === "next" ? sibling.nextElementSibling : sibling.previousElementSibling;
            if (!sibling) {
                return null;
            }
            if (sibling.classList?.contains("fieldset")) {
                return sibling;
            }
        }
        return null;
    }

    // Utiliser la délégation d'événements pour que les boutons fonctionnent même s'ils sont ajoutés dynamiquement
    // Click sur "Enregistrer & continuer"
    $(document).on("click", ".next-form-btn", function() {
        const $button = $(this);
        if ($button.prop("disabled")) {
            return;
        }

        const originalButtonHtml = $button.html();
        const loadingLabel = $button.data("loading-text") || "Envoi en cours...";

        const setButtonLoadingState = () => {
            $button.prop("disabled", true);
            $button.addClass("pointer-events-none opacity-70");
            $button.html(`
                <span class="inline-flex items-center justify-center gap-2">
                    <i class="ri-loader-4-line animate-spin text-base"></i>
                    <span>${loadingLabel}</span>
                </span>
            `);
        };

        const resetButtonState = () => {
            $button.prop("disabled", false);
            $button.removeClass("pointer-events-none opacity-70");
            $button.html(originalButtonHtml);
        };

        current_fieldset = $button.closest(".fieldset")[0];
        if (!current_fieldset) {
            return;
        }
        
        next_fieldset = findSiblingFieldset(current_fieldset, "next");
        
        let form = $button.closest("form");
        let key = form.data("key");
        
        let formData = new FormData(form[0]);
        formData.append("form_key", key);
        
        let skill = form.find("input[name=hidden-skills").val();
        if (typeof skill != "undefined") {
            formData.append("skills", skill);
        }
        
        let action = form.attr("action");
        
        $.ajax({
            url: action,
            method: "POST",
            data: formData,
            dataType: "json",
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function() {
                setButtonLoadingState();
            },
            success: function(res) {
                if (res.status == "error") {
                    if (typeof logErrorMsg === "function") {
                        logErrorMsg(res.data);
                    }
                    if (res.data?.course_id) {
                        if (typeof toastr !== "undefined") {
                            toastr.error(res.data.course_id);
                        }
                    }
                } else if (res.status == "success") {
                    if (res.hasOwnProperty("menu_type") && res.menu_type == "bundle") {
                        $(".bundleId").val(res.bundle_id);
                    } else {
                        $('input[name="hidden-skills"]').val("");
                        $(".courseId").val(res.course_id);
                        if (res.key == "pricing") {
                            $("#pricingId").val(res.price_id);
                        }
                    }

                    // Afficher le toast de succès
                    if (res.hasOwnProperty("message") && res.message) {
                        if (typeof toastr !== "undefined") {
                            toastr.success(res.message);
                        }
                    }

                    // Redirection si URL fournie
                    if (res.hasOwnProperty("url") && res.url) {
                        location.replace(res.url);
                        return;
                    }

                    // Passer automatiquement au fieldset suivant (curriculum)
                    if (next_fieldset) {
                        const updatedFieldsets = document.querySelectorAll(".fieldset");
                        const nextIndex = Array.from(updatedFieldsets).indexOf(next_fieldset);
                        if (nextIndex >= 0) {
                            showFieldset(nextIndex);
                        } else {
                            next_fieldset.scrollIntoView({ behavior: "smooth", block: "start" });
                        }
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('❌ [Stepper] Erreur AJAX:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status,
                });
                if (typeof toastr !== "undefined") {
                    toastr.error("Une erreur est survenue");
                }
            },
            complete: function() {
                resetButtonState();
            }
        });
    });

    // Click sur "Précédent"
    $(document).on("click", ".prev-form-btn", function() {
        current_fieldset = $(this).closest(".fieldset")[0];
        if (!current_fieldset) return;
        
        previous_fieldset = findSiblingFieldset(current_fieldset, "prev");
        
        if (previous_fieldset && previous_fieldset.classList.contains("fieldset")) {
            const updatedFieldsets = document.querySelectorAll(".fieldset");
            let prevIndex = Array.from(updatedFieldsets).indexOf(previous_fieldset);
            if (prevIndex >= 0) {
                showFieldset(prevIndex);
            }
        }
    });

    // Navigation du stepper menu
    function buttonActivation() {
        scrollLeftValue = Math.ceil(stepperMenu?.scrollLeft);
        let scrollableWidth = stepperMenu?.scrollWidth - stepperMenu?.clientWidth;

        if (prevStepButton) {
            prevStepButton.style.display = scrollableWidth > scrollLeftValue ? "block" : "none";
        }
        if (nextStepButton) {
            nextStepButton.style.display = scrollableWidth > scrollLeftValue ? "block" : "none";
        }
        if (prevStepButton) {
            prevStepButton.style.display = scrollLeftValue > 0 ? "block" : "none";
        }
    }

    nextStepButton?.addEventListener("click", () => {
        stepperMenu.scrollLeft += 200;
        buttonActivation();
    });

    prevStepButton?.addEventListener("click", () => {
        stepperMenu.scrollLeft -= 200;
        buttonActivation();
    });

    // Dragging du stepper menu
    stepperMenu?.addEventListener("mousemove", (drag) => {
        if (!isDragging) return;
        if (stepperMenu) {
            stepperMenu.scrollLeft -= drag.movementX;
            stepperMenu.classList.add("dragging");
        }
    });

    document.addEventListener("mouseup", () => {
        isDragging = false;
        stepperMenu?.classList.remove("dragging");
    });

    stepperMenu?.addEventListener("mousedown", () => {
        isDragging = true;
    });

    buttonActivation();

    window.addEventListener("resize", function() {
        buttonActivation();
    });
});