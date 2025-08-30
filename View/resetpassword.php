<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>resetpassword</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            width: 300px;
        }
        input[type="password"] {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        #message {
            margin-top: -10px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
        }
    </style>

</head>
<body>
    <form action="" method="post">
        <input type="password" name="new_password" placeholder="New Password">
        <input type="password" name="confirm_password" placeholder="Confirm New Password">
        <p id='message'></p>
        <button type="submit">update password</button>
    </form>
    <script>
        const newPassword = document.querySelector('input[name="new_password"]');
        const confirmPassword = document.querySelector('input[name="confirm_password"]');
        const message = document.getElementById('message');
        const form=document.querySelector('form');


        confirmPassword.addEventListener('keyup', () => {
            if (newPassword.value === confirmPassword.value) {
                message.style.color = 'green';
                message.textContent = 'Passwords match';
             //   requette au backend en api
                
form.addEventListener('submit', (e) => {
                e.preventDefault();
            
            
             fetch('/new_password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    
                },
                body: JSON.stringify({
                    newPassword:newPassword.value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Password reset successfully!');
                    // Redirect to login page
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while resetting password.');
            });
            
             
          });  

            } else {
                message.style.color = 'red';
                message.textContent = 'Passwords do not match';
            }
        });
        
    </script>
    
    
</body>
</html>