//si aqui googlee este array no pensaba escribir a mano cada coolor
const arrayColores = [
    "#FF5733", // Rojo Naranja
    "#33FF57", // Verde Brillante
    "#3357FF", // Azul Intenso
    "#FF33A8", // Rosa Fucsia
    "#33FFF5", // Cian Claro
    "#F5FF33", // Amarillo Limón
    "#FF8C33", // Naranja Oscuro
    "#8C33FF", // Violeta
    "#FF3333", // Rojo Puro
    "#33FF8C", // Verde Esmeralda
    "#338CFF", // Azul Cielo
    "#A833FF", // Púrpura
    "#FF33F5", // Magenta
    "#00FFF5", // Humo Blanco (Gris muy claro)
    "#2C3E50", // Azul Noche (Oscuro)
    "#E74C3C", // Rojo Alizarin
    "#2ECC71", // Verde Esmeralda claro
    "#3498DB", // Azul Peter River
    "#9B59B6", // Amatista
    "#F1C40F", // Girasol
    "#E67E22", // Zanahoria
    "#1ABC9C", // Turquesa
    "#7F8C8D", // Gris Asbesto
    "#C0392B", // Rojo Granada
    "#8E44AD"  // Glicinia
];


const limpiarData = async () => {
    const data = await getData();
    const llaves = [... new Set(data.map(item => item.producto.producto))];
    var labels = {};//porque la usare mas tarde 
    //le meto las llaves
    llaves.forEach(producto => {
        labels[producto] = 0;
    });
    //agrupo segun producto
    data.map(item => {
        if (item.unidad_medida == 'kilogramos') {
            labels[item.producto.producto] += Number(item.cantidad);
        } else if (item.unidad_medida == 'libras') {
            labels[item.producto.producto] += Number(item.cantidad) / 2.205;
        }
    });

    return labels;
}



//toma la data del getData, limpia  y la grafica 
const graphic = async () => {
    //ok necesito agrupar por producto y sumar las cantidades
    const canvas = document.getElementById('graphic');
    // obtengo el producto
    const labels = await limpiarData();

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: Object.keys(labels),
            datasets: [{
                label: 'Productos',
                data: Object.values(labels),
                backgroundColor: arrayColores
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Distribución de la Producción por Tipo de Producto',
                    font: {
                        size: 20
                    },
                    padding: {
                        top: 10,
                        bottom: 30
                    }
                }
            }
        }
    });



    const $tbody = $('#tabla tbody');
    $tbody.empty();

    $.each(labels, function (index, item) {
        const fila = `
            <tr>
                <td>${index}</td>
                <td>${item} kg</td>
            </tr>
        `;
        $tbody.append(fila);
    });

}

graphic();


