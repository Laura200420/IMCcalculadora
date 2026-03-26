<!DOCTYPE html>
<?php
$nombre = "";
$peso = "";
$estatura = "";
$imc = "";
$clasificacion = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $peso = $_POST["peso"];
    $estatura = $_POST["estatura"];

    if ($peso > 0 && $estatura > 0) {
        $imc = $peso / ($estatura * $estatura);

        if ($imc < 18.5) {
            $clasificacion = "Bajo peso";
        } elseif ($imc < 24.9) {
            $clasificacion = "Normal";
        } elseif ($imc < 29.9) {
            $clasificacion = "Sobrepeso";
        } else {
            $clasificacion = "Obesidad";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Calculadora IMC</title>

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
        <script src="script.js" defer></script>

    </head>
    <body class="bg-light">

        <div class="container mt-5">
            <h2 class="text-center">Calculadora de IMC</h2>

            <!-- FORMULARIO -->
            <form method="POST" class="card p-4 shadow">

                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" required value="<?= $nombre ?>">
                </div>

                <div class="mb-3">
                    <label>Peso (kg)</label>
                    <input type="number" step="0.1" name="peso" class="form-control" required value="<?= $peso ?>">
                </div>

                <div class="mb-3">
                    <label>Estatura (m)</label>
                    <input type="number" step="0.01" name="estatura" class="form-control" required value="<?= $estatura ?>">
                </div>

                <button class="btn btn-primary">Calcular IMC</button>
                <button type="button" onclick="limpiar()" class="btn btn-secondary">Limpiar</button>

            </form>

            <!-- RESULTADO -->
            <?php if ($imc != ""): ?>
                <div id="resultado" class="alert alert-info mt-4">
                    <h4>Resultado</h4>
                    <p><strong>Nombre:</strong> <?= $nombre ?></p>
                    <p><strong>IMC:</strong> <?= number_format($imc, 2) ?></p>
                    <p><strong>Clasificación:</strong> <?= $clasificacion ?></p>

                    <button class="btn btn-warning" onclick="abrirModal()">Editar Datos</button>
                </div>
            <?php endif; ?>
        </div>

        <!-- MODAL -->
        <div class="modal fade" id="modalEditar" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Editar Datos</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="text" id="editNombre" class="form-control mb-2">
                        <input type="number" id="editPeso" class="form-control mb-2">
                        <input type="number" id="editEstatura" class="form-control mb-2">
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success" onclick="guardarEdicion()">Guardar</button>
                    </div>

                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <!-- DATOS PARA JS -->
        <script>
                            let datos = {
                                nombre: "<?= $nombre ?>",
                                peso: "<?= $peso ?>",
                                estatura: "<?= $estatura ?>"
                            };
        </script>

    </body>
</html>