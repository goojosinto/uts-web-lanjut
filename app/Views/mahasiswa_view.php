<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD AJAX Mahasiswa</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e9ecef;
            color: #495057;
            padding: 40px;
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #007bff;
        }

        .form-group {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            width: 100%;
            background: #28a745;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        button:hover {
            background: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
        }

        table tr:hover {
            background: #f8f9fa;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>CRUD AJAX Data Mahasiswa</h2>

    <div class="form-group">
        <input type="text" id="nama" placeholder="Masukkan Nama" required>
    </div>

    <div class="form-group">
        <input type="text" id="prodi" placeholder="Masukkan Prodi" required>
    </div>

    <button id="btnSimpan">Simpan Data</button>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Prodi</th>
            </tr>
        </thead>
        <tbody id="tbody">
        </tbody>
    </table>

</div>

<script>
$(document).ready(function(){

    loadData();

    function loadData(){
        $.ajax({
            url: "http://localhost/ci4/public/mahasiswa/getData",
            method: "GET",
            dataType: "json",
            success: function(response){
                let html = "";
                response.forEach(function(row){
                    html += "<tr>";
                    html += "<td>" + row.id + "</td>";
                    html += "<td>" + row.nama + "</td>";
                    html += "<td>" + row.prodi + "</td>";
                    html += "</tr>";
                });
                $("#tbody").html(html);
            }
        });
    }

    $("#btnSimpan").click(function(){
        let nama = $("#nama").val();
        let prodi = $("#prodi").val();

        $.ajax({
            url: "http://localhost/ci4/public/mahasiswa/simpan",
            method: "POST",
            data: {
                nama: nama,
                prodi: prodi
            },
            success: function(response){
                alert("Data berhasil disimpan");
                $("#nama").val('');
                $("#prodi").val('');
                loadData();
            }
        });
    });

});
</script>

</body>
</html>
