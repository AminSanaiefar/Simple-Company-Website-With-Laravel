document.addEventListener("DOMContentLoaded", function (){
    function saveChanges(element) {
        let url = element.dataset.url;
        let field = element.dataset.field;
        let newValue = element.innerText.trim();

        console.log("this is url: " + url + " this is field: " + field)

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ [field]:newValue })
        })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    console.log(`${field} updated successfully`);
                }
            })
            .catch(error => console.error("Error:", error));
    }

    document.addEventListener('blur', function(e) {
        if (e.target.classList.contains('editable-field')) {
            saveChanges(e.target);
        }
    }, true);

    // ========== Upload Image From Frontend ==========
    // When Click on any image of type editable-image opens the File input of that specific image.
    document.querySelectorAll('.editable-image').forEach(img => {
        img.addEventListener('click', function () {
            // فقط کاربر لاگین‌شده (بر اساس وجود توکن CSRF) اجازه‌ی ویرایش دارد
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            if (!tokenMeta) return;

            // فایل اینپوت مخفی را داخل والد همان عکس پیدا می‌کنیم
            const fileInput = this.parentElement.querySelector('input[type="file"]');
            if (!fileInput) return;

            // ارجاع به عکس را موقتاً روی اینپوت ذخیره می‌کنیم تا در رویداد change استفاده شود
            fileInput._imageElement = this;
            fileInput.click();
        });
    });

    // مدیریت انتخاب فایل
    document.addEventListener('change', function (e) {
        if (e.target.type === 'file' && e.target._imageElement) {
            const img = e.target._imageElement;
            const file = e.target.files[0];
            if (!file) return;

            const url = img.dataset.url;
            const field = img.dataset.field;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const formData = new FormData();
            formData.append(field, file);   // کلید همان نام فیلد (مثلاً image) است
            formData.append('_token', token);

            fetch(url, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.image_url) {
                        img.src = data.image_url;
                        console.log('Image updated successfully');
                    }
                })
                .catch(error => console.error('Error:', error))
                .finally(() => {
                    // پاک‌سازی ارجاع ذخیره‌شده
                    e.target._imageElement = null;
                });
        }
    });
});
