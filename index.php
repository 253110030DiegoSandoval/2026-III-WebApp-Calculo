
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de varias variables</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <h1>Calculadora de varias variables</h1>
    </header>

    <main>

        <h2>Seleccione una operación:</h2>

        <div class="operaciones">
            <a href="#integrales">Integrales</a>
            <a href="#derivadas">Derivadas</a>
            <a href="#raiz">Raíz</a>
            <a href="#graficas">Gráficas</a>
        </div>

        <section id="integrales">
            <h2>Integrales</h2>

            <form>
                <label>Ingrese la función:</label>
                <input type="text" placeholder="Ejemplo: x^2">

                <label>Ingrese el inicio:</label>
                <input type="text">

                <label>Ingrese el fin:</label>
                <input type="text">

                <label>Ingrese el punto:</label>
                <input type="text">

                <button type="button">Calcular integral</button>
            </form>

            <p>Resultado:</p>
        </section>

        <section id="derivadas">
            <h2>Derivadas</h2>

            <form>
                <label>Ingrese la función:</label>
                <input type="text" placeholder="Ejemplo: x^2">

                <button type="button">Calcular derivada</button>
            </form>

            <p>Resultado:</p>
        </section>

        <section id="raiz">
            <h2>Raíz</h2>

            <form>
                <label>Ingrese la función:</label>
                <input type="text" placeholder="Ejemplo: x^2 - 4">

                <button type="button">Calcular raíz</button>
            </form>

            <p>Resultado:</p>
        </section>

        <section id="graficas">
            <h2>Gráficas</h2>

            <form>
                <label>Ingrese la función:</label>
                <input type="text" placeholder="Ejemplo: x^2">

                <button type="button">Generar gráfica</button>
            </form>

            <div id="contenedor-grafica">
                <h3>Gráfica de la función</h3>
                <p>Aquí se mostrará la gráfica.</p>
            </div>
        </section>

    </main>

    <footer>
        <h3>Cálculo de varias variables</h3>
    </footer>

</body>
</html>
