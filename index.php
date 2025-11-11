<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Avaliação com Estrelas</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f5f5f5;
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 480px;
            text-align: center;
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
        }

        .stars {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .star {
            font-size: 40px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .star:hover,
        .star.hovered,
        .star.selected {
            color: #FFD700; /* dourado */
        }

        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background-color: #fff;
            color: #333;
            font-size: 14px;
            margin-top: 20px;
            display: none;
        }

        input[type="submit"] {
            margin-top: 20px;
            padding: 12px 25px;
            background-color: #FFD700;
            color: #000;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #e6c200;
        }

        footer {
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Avalie nosso atendimento</h1>
        <form action="salvar.php" method="post" id="form-avaliacao">
            <div class="stars" id="stars">
                <span class="star" data-value="1">&#9733;</span>
                <span class="star" data-value="2">&#9733;</span>
                <span class="star" data-value="3">&#9733;</span>
                <span class="star" data-value="4">&#9733;</span>
                <span class="star" data-value="5">&#9733;</span>
            </div>

            <input type="hidden" name="nota" id="nota">
            <textarea name="justificativa" id="justificativa" rows="4" placeholder="Nos diga como podemos melhorar..."></textarea>

            <input type="submit" value="Enviar Avaliação">
        </form>
        <footer>Obrigado por nos ajudar a melhorar 💛</footer>
    </div>

    <script>
        const stars = document.querySelectorAll('.star');
        const notaInput = document.getElementById('nota');
        const justificativa = document.getElementById('justificativa');

        stars.forEach(star => {
            star.addEventListener('mouseover', () => {
                resetStars();
                highlightStars(star.dataset.value);
            });

            star.addEventListener('mouseout', resetStars);

            star.addEventListener('click', () => {
                notaInput.value = star.dataset.value;
                markStars(star.dataset.value);

                if (parseInt(star.dataset.value) < 5) {
                    justificativa.style.display = 'block';
                    justificativa.setAttribute('required', true);
                } else {
                    justificativa.style.display = 'none';
                    justificativa.removeAttribute('required');
                    justificativa.value = '';
                }
            });
        });

        function resetStars() {
            stars.forEach(star => star.classList.remove('hovered'));
        }

        function highlightStars(value) {
            for (let i = 0; i < value; i++) {
                stars[i].classList.add('hovered');
            }
        }

        function markStars(value) {
            stars.forEach(star => star.classList.remove('selected'));
            for (let i = 0; i < value; i++) {
                stars[i].classList.add('selected');
            }
        }
    </script>
</body>
</html>
