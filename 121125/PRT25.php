


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&family=Rock+3D&display=swap" rel="stylesheet">
    <title>Document</title>


      
<style>

    :root{
        /* ---------------------- */
        /*      FUENTES           */
        /* ---------------------- */

        --fuenteTitulo: "Rock 3D", system-ui;
        --fuenteTexto: "DynaPuff", system-ui;
    }

    @property --x-0 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 95%
    }

    @property --s-start-0 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 8%
    }

    @property --s-end-0 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 56.590226783981535%
    }

    @property --y-0 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 75%
    }

    @property --c-0 {
        syntax: '<color>';
        inherits: false;
        initial-value: hsla(217.59493670886076, 100%, 30%, 1)
    }

    @property --s-start-1 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 1%
    }

    @property --s-end-1 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 62.39165434620126%
    }

    @property --c-1 {
        syntax: '<color>';
        inherits: false;
        initial-value: hsla(0, 0%, 0%, 1)
    }

    @property --y-1 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 15%
    }

    @property --x-1 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 95%
    }

    @property --c-2 {
        syntax: '<color>';
        inherits: false;
        initial-value: hsla(279.7894736842105, 67%, 27%, 1)
    }

    @property --y-2 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 86%
    }

    @property --s-start-2 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 8.392121895570533%
    }

    @property --s-end-2 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 48.52567687605722%
    }

    @property --x-2 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 2%
    }

    @property --s-start-3 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 8.392121895570533%
    }

    @property --s-end-3 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 48.52567687605722%
    }

    @property --y-3 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 94%
    }

    @property --c-3 {
        syntax: '<color>';
        inherits: false;
        initial-value: hsla(279.7894736842105, 67%, 27%, 1)
    }

    @property --x-3 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 93%
    }

    @property --y-4 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 101%
    }

    @property --s-start-4 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 18%
    }

    @property --s-end-4 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 49.94408311488525%
    }

    @property --x-4 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 55%
    }

    @property --c-4 {
        syntax: '<color>';
        inherits: false;
        initial-value: hsla(217.68844221105527, 100%, 39%, 1)
    }

    @property --x-5 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 90%
    }

    @property --c-5 {
        syntax: '<color>';
        inherits: false;
        initial-value: hsla(217.59493670886076, 100%, 30%, 1)
    }

    @property --y-5 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 47%
    }

    @property --s-start-5 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 11.133917156423086%
    }

    @property --s-end-5 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 51.76366794121349%
    }

    @property --x-6 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 46%
    }

    @property --y-6 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 72%
    }

    @property --c-6 {
        syntax: '<color>';
        inherits: false;
        initial-value: hsla(217.59336099585062, 100%, 47%, 1)
    }

    @property --s-start-6 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 6%
    }

    @property --s-end-6 {
        syntax: '<percentage>';
        inherits: false;
        initial-value: 36.01800730950539%
    }


    @keyframes hero-gradient-animation {
        0% {
            --x-0: 95%;
            --s-start-0: 8%;
            --s-end-0: 56.590226783981535%;
            --y-0: 75%;
            --c-0: hsla(217.59493670886076, 100%, 30%, 1);
            --s-start-1: 1%;
            --s-end-1: 62.39165434620126%;
            --c-1: hsla(0, 0%, 0%, 1);
            --y-1: 15%;
            --x-1: 95%;
            --c-2: hsla(279.7894736842105, 67%, 27%, 1);
            --y-2: 86%;
            --s-start-2: 8.392121895570533%;
            --s-end-2: 48.52567687605722%;
            --x-2: 2%;
            --s-start-3: 8.392121895570533%;
            --s-end-3: 48.52567687605722%;
            --y-3: 94%;
            --c-3: hsla(279.7894736842105, 67%, 27%, 1);
            --x-3: 93%;
            --y-4: 101%;
            --s-start-4: 18%;
            --s-end-4: 49.94408311488525%;
            --x-4: 55%;
            --c-4: hsla(217.68844221105527, 100%, 39%, 1);
            --x-5: 90%;
            --c-5: hsla(217.59493670886076, 100%, 30%, 1);
            --y-5: 47%;
            --s-start-5: 11.133917156423086%;
            --s-end-5: 51.76366794121349%;
            --x-6: 46%;
            --y-6: 72%;
            --c-6: hsla(217.59336099585062, 100%, 47%, 1);
            --s-start-6: 6%;
            --s-end-6: 36.01800730950539%;
        }

        50% {
            --x-0: 25%;
            --s-start-0: 9%;
            --s-end-0: 47.631590766043374%;
            --y-0: 90%;
            --c-0: hsla(217.59493670886076, 100%, 30%, 1);
            --s-start-1: 9%;
            --s-end-1: 73%;
            --c-1: hsla(0, 0%, 0%, 1);
            --y-1: 12%;
            --x-1: 3%;
            --c-2: hsla(279.7894736842105, 67%, 27%, 1);
            --y-2: 71%;
            --s-start-2: 9%;
            --s-end-2: 49.05074977970796%;
            --x-2: 75%;
            --s-start-3: 9%;
            --s-end-3: 49.05074977970796%;
            --y-3: 97%;
            --c-3: hsla(279.7894736842105, 67%, 27%, 1);
            --x-3: 51%;
            --y-4: 75%;
            --s-start-4: 9%;
            --s-end-4: 49.07325835290392%;
            --x-4: 28%;
            --c-4: hsla(217.68844221105527, 100%, 39%, 1);
            --x-5: 42%;
            --c-5: hsla(217.59493670886076, 100%, 30%, 1);
            --y-5: 102%;
            --s-start-5: 9%;
            --s-end-5: 49.48618142677546%;
            --x-6: 42%;
            --y-6: 97%;
            --c-6: hsla(217.61194029850745, 100%, 39%, 1);
            --s-start-6: 9%;
            --s-end-6: 47.075992875412794%;
        }

        100% {
            --x-0: 95%; 
            --s-start-0: 8%;
            --s-end-0: 56.590226783981535%;
            --y-0: 75%;
            --c-0: hsla(217.59493670886076, 100%, 30%, 1);
            --s-start-1: 9%;
            --s-end-1: 38.76465783663554%;
            --c-1: hsla(0, 0%, 0%, 1);
            --y-1: 14%;
            --x-1: 54%;
            --c-2: hsla(279.7894736842105, 67%, 27%, 1);
            --y-2: 95%;
            --s-start-2: 10.200720718860145%;
            --s-end-2: 50.46456494288142%;
            --x-2: 98%;
            --s-start-3: 10.200720718860145%;
            --s-end-3: 50.46456494288142%;
            --y-3: 74%;
            --c-3: hsla(279.7894736842105, 67%, 27%, 1);
            --x-3: 25%;
            --y-4: 101%;
            --s-start-4: 18%;
            --s-end-4: 49.94408311488525%;
            --x-4: 55%;
            --c-4: hsla(217.68844221105527, 100%, 39%, 1);
            --x-5: 90%;
            --c-5: hsla(217.59493670886076, 100%, 30%, 1);
            --y-5: 47%;
            --s-start-5: 11.133917156423086%;
            --s-end-5: 51.76366794121349%;
            --x-6: 90%;
            --y-6: 93%;
            --c-6: hsla(217.5, 100%, 31%, 1);
            --s-start-6: 9%;
            --s-end-6: 47.075992875412794%;
        }
    }


    body {
        min-height: 100vh;
        margin: 0;
        
        --x-0: 95%;
        --y-0: 75%;
        --c-0: hsla(217.59493670886076, 100%, 30%, 1);
        --c-1: hsla(0, 0%, 0%, 1);
        --y-1: 15%;
        --x-1: 95%;
        --c-2: hsla(279.7894736842105, 67%, 27%, 1);
        --y-2: 86%;
        --x-2: 2%;
        --y-3: 94%;
        --c-3: hsla(279.7894736842105, 67%, 27%, 1);
        --x-3: 93%;
        --y-4: 101%;
        --x-4: 55%;
        --c-4: hsla(217.68844221105527, 100%, 39%, 1);
        --x-5: 90%;
        --c-5: hsla(217.59493670886076, 100%, 30%, 1);
        --y-5: 47%;
        --x-6: 46%;
        --y-6: 72%;
        --c-6: hsla(217.59336099585062, 100%, 47%, 1);
        
        
        /* Color de fondo base */
        background-color: hsla(262, 82%, 3%, 1); 
        
        /* La creación del fondo de gradiente (múltiples radial-gradient) */
        background-image: 
            radial-gradient(circle at var(--x-0) var(--y-0), var(--c-0) var(--s-start-0), transparent var(--s-end-0)), 
            radial-gradient(circle at var(--x-1) var(--y-1), var(--c-1) var(--s-start-1), transparent var(--s-end-1)), 
            radial-gradient(circle at var(--x-2) var(--y-2), var(--c-2) var(--s-start-2), transparent var(--s-end-2)), 
            radial-gradient(circle at var(--x-3) var(--y-3), var(--c-3) var(--s-start-3), transparent var(--s-end-3)), 
            radial-gradient(circle at var(--x-4) var(--y-4), var(--c-4) var(--s-start-4), transparent var(--s-end-4)), 
            radial-gradient(circle at var(--x-5) var(--y-5), var(--c-5) var(--s-start-5), transparent var(--s-end-5)), 
            radial-gradient(circle at var(--x-6) var(--y-6), var(--c-6) var(--s-start-6), transparent var(--s-end-6));
        
        /* Aplica la animación */
        animation: hero-gradient-animation 10s linear infinite alternate;
        
        /* Configuración de la mezcla de los gradientes (normal es el valor por defecto) */
        background-blend-mode: normal, normal, normal, normal, normal, normal, normal;
    }

    h2{
        font-size: 3rem;
        font-family: var(--fuenteTitulo);
        color: white;
    }

    .contenedor{
        display: flex;
        text-align: center;
        align-items: center;
        flex-direction: column;
        margin: 1rem;
        color: white;
    }

    .contenedor__formulario{
        display: flex;
        margin-top: 1rem;
        flex-direction: column;
        font-family: var(--fuenteTexto);
    }

    .contenido__form{
        display: flex;
        justify-content: left;
        flex-direction: column;
    }

    .texto {
        display: flex;
        margin-top: 0.1rem;
    }

    .input-e {
        font-family: var(--fuenteTexto);
        margin-bottom: 1.5rem;
        justify-content: right;
        border-radius: 0.5rem;
        width: 20rem;
        height: 2rem;
        background-color: transparent;
        color: white;
        border: 2px solid white;
    }

    .btn-enviar input{
        width: 20rem;
        height: 2.5rem;
        border-radius: 1rem;
        font-family: var(--fuenteTexto);
        
    }
    
    h3{
        font-family: var(--fuenteTexto);
        color: white;
        text-align: center;
        font-size: 3rem;
    }


</style>
</head>

<body>

    <div class="contenedor">
        <h2>Formulario de suma</h2>
    
        <div class="contenedor__formulario">
            <form method="get">
                <div class="contenido__form">
                    <label class='texto' for="">Ingresa el primer número:</label>
                    <br>
                    <input class='input-e' type="number" name="numero1">
                    <br>
                    <label class="texto" for="">Ingresa el segundo número:</label>
                    <br>
                    <input class="input-e" type="number" name="numero2">
                    <br>
                </div>

                <div class="btn-enviar">
                    <input type="submit" value="Enviar">
                </div>
            </form>
        </div>
    </div>
</body>
</html>

 <?php
        // Comprobamos si se enviaron los datos con GET
        if (isset($_GET['numero1']) && isset($_GET['numero2'])) {
            // Obtenemos los valores
            $num1 = $_GET['numero1'];
            $num2 = $_GET['numero2'];

            // Calculamos la suma
            $suma = $num1 + $num2;

            // Mostramos el resultado
            echo "<h3>La suma de $num1 + $num2 es: <strong>$suma</strong></h3>";
        }
?>