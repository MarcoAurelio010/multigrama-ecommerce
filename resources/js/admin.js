function toggleCheckbox() {
    const input = document.querySelector(".input-check-all");

    if (!input) return;

    input.addEventListener("click", () => {
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');

        for (let i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i] != input) checkboxes[i].checked = input.checked;
        }
    });
}

function changeBlogView() {
    const btnToggleCol = document.querySelector(".blog-cta-col");
    const btnToggleRow = document.querySelector(".blog-cta-row");
    const adminListNews = document.querySelector(".admin__news__list");
    const adminNewsTable = document.querySelector(".admin__blog__row");

    if (btnToggleCol || btnToggleRow) {
        btnToggleCol.addEventListener("click", () => {
            btnToggleRow.classList.remove("active");
            btnToggleCol.classList.add("active");
            adminListNews.classList.remove("row-view");
            adminNewsTable.classList.remove("active");
        });

        btnToggleRow.addEventListener("click", () => {
            btnToggleCol.classList.remove("active");
            btnToggleRow.classList.add("active");
            adminListNews.classList.add("row-view");
            adminNewsTable.classList.add("active");
        });
    }
}

function jqueryMasks() {
    $(document).ready(function () {
        var SPMaskBehavior = function (val) {
                return val.replace(/\D/g, "").length === 11
                    ? "(00) 00000-0000"
                    : "(00) 0000-00009";
            },
            spOptions = {
                onKeyPress: function (val, e, field, options) {
                    field.mask(SPMaskBehavior.apply({}, arguments), options);
                },
            };
        if ($().mask) {
            $(".cep").mask("00000-000");
            $(".phone_with_ddd").mask(SPMaskBehavior, spOptions);
            $(".cpf").mask("000.000.000-00", { reverse: true });
            $(".cnpj").mask("00.000.000/0000-00", { reverse: true });
            $(".money").mask("000.000.000.000.000,00", { reverse: true });
            $(".money2").mask("#.##0,00", { reverse: true });
            $(".variable_size").mask("AAA");
            $(".hexadecimal").mask("AAAAAA");
        }
    });
}

function swiperCarousel() {
    var createProduct = new Swiper(".swiper-product", {
        loop: false,
        spaceBetween: 10,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        thumbs: {
            swiper: createProductThumb,
        },
    });

    var createProductThumb = new Swiper(".swiper-thumb", {
        loop: false,
        spaceBetween: 10,
        slidesPerView: 4,
        breakpoints: {
            1280: {
                slidesPerView: 8,
            },
            980: {
                slidesPerView: 6,
            },
            600: {
                slidesPerView: 4,
            },
        },
    });
}

function wysiwygEditor() {
    if ($().summernote) {
        $("#especificacoes-produto").summernote({
            placeholder: "Título...",
            tabsize: 1,
            minHeight: 41,
            height: 300,
            dialogsInBody: false,
            tooltip: false,
            toolbar: [
                ["font", ["bold", "italic", "underline"]],
                ["para", ["ul"]],
            ],
        });
    }
}

function previewLoadImage() {
    const chooseFile = document.querySelectorAll(".choose-file");
    const imgPreview = document.querySelectorAll(".img-preview");
    const imgAlreadyPreview = document.querySelectorAll(".img-already-preview");
    const imgThumbAlreadyPreview = document.querySelectorAll(
        ".img-thumb-already-preview",
    );
    const imgPreviewThumb = document.querySelectorAll(".choose-file-label");
    const productCarousel = document.querySelector(".add-product");
    const removeImg = imgPreviewThumb ? imgPreviewThumb.parentNode : null;
    const removeImgThumb = imgThumbAlreadyPreview
        ? imgThumbAlreadyPreview.parentNode
        : null;

    chooseFile.forEach((file, index) => {
        file.addEventListener("change", () => {
            getImgData(file, index);
        });
    });

    function getImgData(file, index) {
        const files = file.files[0];
        if (files) {
            const fileReader = new FileReader();
            fileReader.readAsDataURL(files);
            fileReader.addEventListener("load", function () {
                if (removeImg) {
                    removeImg.removeChild(imgAlreadyPreview);
                }
                if (removeImgThumb) {
                    removeImgThumb.removeChild(imgThumbAlreadyPreview);
                }
                imgPreview[index].style.display = "block";
                imgPreview[index].innerHTML =
                    '<img src="' + this.result + '" />';
                imgPreview[index].style.border = "none";
                if (imgPreviewThumb[index]) {
                    imgPreviewThumb[index].style.display = "block";
                    imgPreviewThumb[index].innerHTML =
                        '<img src="' + this.result + '" />';
                }
                chooseFile[index].parentNode.style.border = "none";

                if (productCarousel)
                    productCarousel.classList.add("image-uploaded");
            });
        }
    }
}

function insertVariableRow() {
    const btnAddVariable = document.querySelector(".variables-btn");
    const addVariableRow = document.querySelector(
        ".variables-table-row.d-none",
    );

    if (btnAddVariable) {
        btnAddVariable.addEventListener("click", () => {
            if (addVariableRow) {
                if (addVariableRow.classList.contains("d-none")) {
                    addVariableRow.classList.remove("d-none");
                } else {
                    addVariableRow.classList.add("d-none");
                }
            }
        });
    }
}

function changeColorType() {
    const inputAddHexa = document.getElementById("add_hexa");
    const inputAddTextura = document.getElementById("add_textura");
    const selectColorType = document.getElementById("color_type");

    if (selectColorType) {
        selectColorType.addEventListener("change", () => {
            if (inputAddHexa.classList.contains("d-none")) {
                inputAddTextura.classList.add("d-none");
                inputAddHexa.classList.remove("d-none");
            } else {
                inputAddHexa.classList.add("d-none");
                inputAddTextura.classList.remove("d-none");
            }
        });
    }
}
toggleCheckbox();
changeBlogView();
jqueryMasks();
swiperCarousel();
wysiwygEditor();
previewLoadImage();
insertVariableRow();
changeColorType();
