
$(document).ready(() => {

    $("#generarExcel").click(async () => {

        const data = await limpiarData();
        const result = await fetch("src/models/generarxlsx.php", {
            method: "POST",
            headers: { 'Content-Type': 'application/json' }, 
            body: JSON.stringify({
                datos: data,
            })
        })

        if (!result.ok) {
            throw new Error("Error al generar el archivo Excel");
        }
     
        const blob = await result.blob();
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'produccion.xlsx';
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(url);

    });

});
  

 

