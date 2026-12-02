function compressImage(file, maxWidth = 1280, quality = 0.7) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();

        reader.onload = event => {
            const img = new Image();
            img.onload = () => {
                // Criar canvas
                const canvas = document.createElement("canvas");
                const ctx = canvas.getContext("2d");

                // Redimensionar mantendo proporção
                let width = img.width;
                let height = img.height;

                if (width > maxWidth) {
                    height = Math.floor((maxWidth / width) * height);
                    width = maxWidth;
                }

                canvas.width = width;
                canvas.height = height;

                ctx.drawImage(img, 0, 0, width, height);

                // Exportar como JPEG comprimido
                canvas.toBlob(
                    (blob) => {
                        resolve(blob);
                    },
                    "image/jpeg",
                    quality  // 0.0 = mais compressão / 1.0 = melhor qualidade
                );
            };

            img.src = event.target.result;
        };

        reader.onerror = reject;
        reader.readAsDataURL(file);
    });
}

//------------------------------------------------------------------------------------

const input = document.querySelector("#foto");

input.addEventListener("change", async () => {
    const file = input.files[0];

    // ⬇ Comprimir antes de enviar
    const compressedBlob = await compressImage(file, 1280, 0.7);

    // Criar arquivo novo para enviar
    const compressedFile = new File([compressedBlob], file.name, { type: "image/jpeg" });

    const formData = new FormData();
          formData.append("foto", compressedFile);

    axios.post("upload.php", formData, {
        headers: { "Content-Type": "multipart/form-data" }
    })
    .then(res => console.log(res.data))
    .catch(err => console.error(err));
});
