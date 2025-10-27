<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <style>
        div {
            width: 600px;
            margin: auto;
            padding-top: 50px;
        }
        label {
            font-weight: bold;
        }
        .form-control {
            width: 100%;
            margin-bottom: 15px;
            padding: 8px;
            box-sizing: border-box;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div>
        <form action="mail.php" method="post">
            <label for="">Email</label>
            <input type="text" class="form-control" name="email" placeholder="Email">
            <label for="">Subject</label>
            <input type="text" class="form-control" name="name" placeholder="Name">
            <label for="">Nội dung</label>
            <textarea name="content" id="editor" class="form-control" rows="10" cols="80" placeholder="Nội dung"></textarea>
            <script>
                CKEDITOR.replace('editor');
            </script>
            <input type="file" name="file" class="form-control" id="fileToUpload">
            <button type="submit" class="btn btn-primary">Gửi mail</button>
        </form>
    </div>
</body>
</html>