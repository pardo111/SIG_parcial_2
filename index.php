<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producción Agrícola</title>

    <script src="./resources/js/jquery-3.5.1.min.js"></script>
    <script src="./resources/js/chart.js"></script>
    <script src="./resources/js/popper.min.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center">

    <header class="w-full bg-white shadow-md py-4 mb-6">
        <h1 class="text-center text-2xl font-bold text-gray-700">
            Producción Agrícola
        </h1>
    </header>

    <div class="w-full max-w-6xl px-4">

        <div class="flex flex-wrap gap-4 mb-6 justify-center">

            <button id="generarPdf"
                class="flex items-center gap-2 px-5 py-2 rounded-lg bg-red-500 text-white font-semibold shadow-md hover:bg-red-600 hover:scale-105 active:scale-95 transition">
                Generar PDF
            </button>

            <button id="generarExcel"
                class="flex items-center gap-2 px-5 py-2 rounded-lg bg-green-500 text-white font-semibold shadow-md hover:bg-green-600 hover:scale-105 active:scale-95 transition">
                Descargar Excel
            </button>

        </div>

        <div class="bg-white rounded-xl shadow-md p-4 mb-6">
            <h2 class="text-lg font-semibold text-gray-600 mb-4">Gráfica de Producción</h2>
            <canvas id="graphic" class="w-full h-80"></canvas>
        </div>

        <div class="bg-white rounded-xl shadow-md p-4">
            <h2 class="text-lg font-semibold text-gray-600 mb-4">Detalle de Producción</h2>

            <div class="overflow-x-auto">
                <table id="tabla" class="min-w-full text-sm text-gray-700">
                    <thead class="bg-gray-200 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 text-left">Producto</th>
                            <th class="px-6 py-3 text-left">Cantidad (kg)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="./resources/js/getData.js"></script>
    <script src="./resources/js/graphic.js"></script>
    <script src="./resources/js/generarpdf.js"></script>
    <script src="./resources/js/generarxlsx.js"></script>

</body>

</html>