$(function () {
    jQuery('[data-bs-toggle="tooltip"]').tooltip();
    jQuery('[data-bs-toggle="modal"][title]').tooltip();
});

function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

const btnCopy = document.querySelector(".btnCopy");
if (btnCopy) {
    btnCopy.addEventListener("click", () => {
        navigator.clipboard.writeText(window.location.href);
        alert("لینک کپی شد");
    });
}

function stories() {
    const showStoryBtn = document.querySelectorAll('.showStoryBtn');
    const videoStory = document.getElementById('videoStory');
    const storyModal = document.getElementById('storyModal');

    if (showStoryBtn.length > 0 && videoStory) {
        showStoryBtn.forEach(showStoryBtnItem => {
            showStoryBtnItem.addEventListener('click', function () {
                try {
                    videoStory.src = showStoryBtnItem.getAttribute('data-story');
                    videoStory.play();
                } catch (e) {
                    console.log(e);
                }
            });
        });
    }

    if (storyModal && videoStory) {
        storyModal.addEventListener('hidden.bs.modal', () => {
            videoStory.src = "";
        });
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const video = document.getElementById("aboutVideo");
    const playButton = document.querySelector(".play-btn");
    const playIcon = document.getElementById("play-icon");

    if (video && playButton && playIcon) {
        playButton.addEventListener("click", () => {
            if (video.paused) {
                video.play();
                playButton.style.display = "none";
            } else {
                video.pause();
            }
        });

        video.addEventListener("pause", () => {
            playButton.style.display = "flex";
            playIcon.className = "bi bi-play-fill";
        });

        video.addEventListener("play", () => {
            playIcon.className = "bi bi-pause-fill";
        });
    }
});

function selectColor(element) {
    document.querySelectorAll('.color-box').forEach(box => {
        box.classList.remove('selected');
    });

    element.classList.add('selected');
}

/* Typewriter Animation */
document.addEventListener("DOMContentLoaded", function () {
    const typeWriterElement = document.getElementById("typewriter-text");

    if (typeWriterElement) {
        try {
            const words = JSON.parse(typeWriterElement.getAttribute("data-words"));
            let wordIndex = 0;
            let charIndex = 0;
            let isDeleting = false;
            let typingSpeed = 70;
            let deletingSpeed = 40;
            let delayBetweenWords = 2000;

            function type() {
                const currentWord = words[wordIndex];

                if (isDeleting) {
                    typeWriterElement.textContent = currentWord.substring(0, charIndex - 1);
                    charIndex--;
                } else {
                    typeWriterElement.textContent = currentWord.substring(0, charIndex + 1);
                    charIndex++;
                }

                let speed = isDeleting ? deletingSpeed : typingSpeed;

                if (!isDeleting && charIndex === currentWord.length) {
                    speed = delayBetweenWords;
                    isDeleting = true;
                } else if (isDeleting && charIndex === 0) {
                    isDeleting = false;
                    wordIndex = (wordIndex + 1) % words.length;
                    speed = 500;
                }

                setTimeout(type, speed);
            }

            if (words && words.length > 0) {
                setTimeout(type, 1000);
            }
        } catch (error) {
            console.error("Error parsing data-words for typewriter effect:", error);
        }
    }
});

/* Shipping Method Toggle Logic */
document.addEventListener("DOMContentLoaded", () => {
    const shippingRadios = document.querySelectorAll('input[name="shipping_method"]');

    if (shippingRadios.length > 0) {
        const timeIcon = document.querySelector('.bi-clock');
        if (timeIcon) {
            const timeHeader = timeIcon.parentElement;
            const timeTabs = document.querySelector('#myTab')?.parentElement;
            const timeTextDisplay = document.querySelector('#showTime')?.parentElement;

            // Add all elements that need to be hidden to an array
            const shippingElementsToToggle = [timeHeader, timeTabs, timeTextDisplay];

            shippingRadios.forEach((radio, index) => {
                radio.addEventListener('change', (e) => {
                    // Only show timing options if the first option (Peyk) is selected
                    if (index === 0 && e.target.checked) {
                        shippingElementsToToggle.forEach(el => {
                            if (el) el.classList.remove('d-none');
                        });
                    } else {
                        shippingElementsToToggle.forEach(el => {
                            if (el) el.classList.add('d-none');
                        });
                    }
                });
            });

            // Initial check on page load
            if (!shippingRadios[0].checked) {
                shippingElementsToToggle.forEach(el => {
                    if (el) el.classList.add('d-none');
                });
            }
        }
    }
});

/* Payment Method Discount Logic */
document.addEventListener("DOMContentLoaded", () => {
    const paymentRadios = document.querySelectorAll('input[name="payment"]');

    if (paymentRadios.length > 0) {
        const factorDiv = document.querySelector('.factor');
        if (!factorDiv) return;

        const factorItems = factorDiv.querySelectorAll('.factor-item');
        let productsPriceEl, shippingPriceEl, discountRow, totalPriceEl;

        // Find relevant elements based on their text content
        factorItems.forEach(item => {
            const text = item.innerText;
            if (text.includes('مبلغ کالاها')) {
                productsPriceEl = item.querySelector('span:last-child, p:last-child');
            } else if (text.includes('هزینه ارسال')) {
                shippingPriceEl = item.querySelector('span:last-child, p:last-child');
            } else if (text.includes('تخفیف پرداخت نقدی')) {
                discountRow = item;
            } else if (text.includes('مبلغ قابل پرداخت')) {
                totalPriceEl = item.querySelector('strong:last-child');
            }
        });

        if (productsPriceEl && shippingPriceEl && discountRow && totalPriceEl) {

            // Helper function to convert Persian numbers to English and parse integer
            const parsePersianNumber = (str) => {
                const persianNumbers = [/۰/g, /۱/g, /۲/g, /۳/g, /۴/g, /۵/g, /۶/g, /۷/g, /۸/g, /۹/g];
                let englishStr = str;
                for (let i = 0; i < 10; i++) {
                    englishStr = englishStr.replace(persianNumbers[i], i);
                }
                return parseInt(englishStr.replace(/,/g, '').replace(/[^\d]/g, ''), 10) || 0;
            };

            // Helper function to format numbers back to Persian with commas
            const formatPersianPrice = (num) => {
                return new Intl.NumberFormat('fa-IR').format(num) + ' تومان';
            };

            const productsPrice = parsePersianNumber(productsPriceEl.innerText);
            const shippingPrice = parsePersianNumber(shippingPriceEl.innerText);
            const baseTotal = productsPrice + shippingPrice;
            const discountAmount = Math.round(productsPrice * 0.10); // 10% discount on products only

            const updatePrices = (isCash) => {
                if (isCash) {
                    // Show discount row using bootstrap d-none class
                    discountRow.classList.remove('d-none');
                    totalPriceEl.innerText = formatPersianPrice(baseTotal - discountAmount);
                } else {
                    // Hide discount row
                    discountRow.classList.add('d-none');
                    totalPriceEl.innerText = formatPersianPrice(baseTotal);
                }
            };

            // Listen to payment method changes
            paymentRadios.forEach((radio, index) => {
                radio.addEventListener('change', (e) => {
                    // Index 0 is assumed to be Cash/Online Payment
                    updatePrices(index === 0 && e.target.checked);
                });
            });

            // Initial calculation on load
            updatePrices(paymentRadios[0].checked);
        }
    }
});
