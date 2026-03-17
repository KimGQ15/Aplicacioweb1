<!DOCTYPE html>
<html>
<head>
    <title>Main</title>
        <style>
        body{
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
        }

        h1{
            color: #333;
        }

        a{
           display: inline-block;
           width: 150px;
           margin: 10px;
           padding: 10px;
           background-color: #1e87f0;
           color: white;
           text-decoration: none;
           border-radius: 5px;
           text-align: center;
        }

        a:hover{
            background-color: #0f6cd1;
        }

        input{
            margin-top: 15px;
            padding: 8px;
            width: 200px;
        }
    </style>
</head>
<body>

<h1>Pagina principal</h1>

<a href="/books">Books</a><br>
<a href="/authors">Authors</a><br>
<a href="/publishers">Publishers</a><br>

<label>Buscar:</label>
<input type="text">

</body>
</html>