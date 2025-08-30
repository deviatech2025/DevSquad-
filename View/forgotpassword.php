<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
        }
        .container {
            max-width: 400px;
            margin: 10vh auto;
            padding: 2.5rem;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
        }
        .logo {
            width: 60px;
            height: 60px;
            margin-bottom: 1.5rem;
        }
        h2 {
            font-size: 1.875rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.75rem;
        }
        p {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        input[type="email"] {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            color: #333;
            transition: all 0.3s ease;
        }
        input[type="email"]:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        }
        button {
            width: 100%;
            padding: 1rem 1.25rem;
            background-color: #007bff;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1.125rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }
        .back-to-login {
            margin-top: 1.5rem;
            font-size: 0.9375rem;
        }
        .back-to-login a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .back-to-login a:hover {
            color: #0056b3;
            text-decoration: underline;
        }
    </style>
    <div class="container">
        <img src="https://placehold.co/60x60/E0F7FA/023E8A?text=LS" alt="Link-Shield Logo" class="logo">
        <h2>Mot de passe oublié ?</h2>
        <p>Entrez votre adresse e-mail ci-dessous et nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>
        <form action="/forgotpassword" method="POST">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="votre.email@example.com" required>
                <p id="error"></p>
                <p id="success"></p>
            </div>
            <button type="submit">Envoyer le lien de réinitialisation</button>
        </form>
        <div class="back-to-login">
            <a href="login.php">Retour à la connexion</a>
        </div>
    </div>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    inter: ['Inter', 'sans-serif'],
                },
            },
        },
    };
</script>
    
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Empêche l'envoi du formulaire par défaut

            const emailInput = document.getElementById('email');
            const email = emailInput.value;

            // Ici, vous feriez une requête AJAX vers votre backend pour envoyer l'e-mail de réinitialisation
            console.log('Demande de réinitialisation de mot de passe pour:', email);
            // Exemple d'appel Fetch API (à adapter à votre API backend)
           
            fetch('/sendresetcode', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email: email }),
            })
            .then(response => response.json())

            .then(data => {
                if (data.success) {
                    document.getElementById('success').innerText = data.message;
                    document.getElementById('error').innerText = '';

                    // Rediriger ou afficher un message de succès apres 2 secondes

            setTimeout(() => {


                window.location.href = '/verificationpassword?email='+email
            }, 2000);

                } else {

                    document.getElementById('error').innerText = data.message;
                    document.getElementById('success').innerText = '';
                    
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                document.getElementById('error').innerText = 'Une erreur est survenue. Veuillez réessayer.';
                document.getElementById('success').innerText = '';
                
            });
            
            

            // Simulation d'une réponse du serveur
            setTimeout(() => {
                // alert(`Un lien de réinitialisation a été envoyé à ${email}. Veuillez vérifier votre boîte de réception.`);
                // Rediriger l'utilisateur ou afficher un message de succès
                // window.location.href = 'login.php'; 
                // document.getElementById('error').innerText = 'data.message';
               
            }, 1000);
        });
    });
</script>

</body>
</html>