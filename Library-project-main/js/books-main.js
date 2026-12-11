window.addEventListener('DOMContentLoaded', (event) => {
    console.log("مرحباً بك في معرض الكتب - مكتبة المعرفة");
});

document.addEventListener("DOMContentLoaded", function() {
    const selectedBooks = new Set();

    const selectBtns = document.querySelectorAll(".select-btn");
    selectBtns.forEach(btn => {
        btn.addEventListener("click", function(e) {
            e.stopPropagation();
            toggleSelection(this.closest(".book-card"));
        });
    });

    const bookCards = document.querySelectorAll(".book-card");
    bookCards.forEach(card => {
        card.addEventListener("click", function() {
            toggleSelection(this);
        });
    });

    function toggleSelection(card) {
        const bookNameElement = card.parentElement.querySelector(".book-name");
        if (!bookNameElement) return;
        
        const bookName = bookNameElement.textContent;
        card.classList.toggle("selected");
        
        if (card.classList.contains("selected")) {
            selectedBooks.add(bookName);
            const btn = card.querySelector(".select-btn");
            if (btn) btn.textContent = "تم الاختيار";
        } else {
            selectedBooks.delete(bookName);
            const btn = card.querySelector(".select-btn");
            if (btn) btn.textContent = "اختر";
        }
    }

    const btnBuy = document.getElementById("btnBuy");
    if (btnBuy) {
        btnBuy.addEventListener("click", function() {
            if (selectedBooks.size === 0) {
                alert("الرجاء اختيار كتاب واحد على الأقل قبل الشراء.");
            } else {
                alert("تمت عملية الشراء بنجاح للكتب التالية:\n- " + Array.from(selectedBooks).join("\n- "));
            }
        });
    }

    const btnRent = document.getElementById("btnRent");
    if (btnRent) {
        btnRent.addEventListener("click", function() {
            if (selectedBooks.size === 0) {
                alert("الرجاء اختيار كتاب واحد على الأقل قبل الاستعارة.");
            } else {
                alert("تمت عملية الاستعارة بنجاح للكتب التالية:\n- " + Array.from(selectedBooks).join("\n- "));
            }
        });
    }
});
