$(document).ready(() => {
    $("#generarPdf").click(async () => {
        const canvas = document.getElementById("graphic");
        const imagen = canvas.toDataURL("image/png");

        const data = await limpiarData();
        fetch("src/models/generarpdf.php", {
            method: "POST",
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                datos: data,
                imagen: imagen
            })
        })
            .then(res => {
                if (!res.ok) throw new Error('Error en el servidor');
                return res.blob();
            })
            .then(blob => {
                const url = URL.createObjectURL(blob);
                window.open(url);
            })
            .catch(err => console.error("Error al generar PDF:", err));
    });
});

