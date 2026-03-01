<? require_once './db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anno Online</title>
    <link rel="stylesheet" type="text/css" href="./style/style.css">
    <script defer src="./js/system.js"></script>
    <script defer src="./js/main.js"></script>
</head>
<body>
    <main class="map-main">
        <style>
            .terrain-0 { background-image: url(../img/<?= $territories[0]['img'] ?>); }
            .terrain-1 { background-image: url(../img/<?= $territories[1]['img'] ?>); }
            .terrain-2 { background-image: url(../img/<?= $territories[2]['img'] ?>); }
            .terrain-3 { background-image: url(../img/<?= $territories[3]['img'] ?>); }
            .terrain-4 { background-image: url(../img/<?= $territories[4]['img'] ?>); }
            .terrain-5 { background-image: url(../img/<?= $territories[5]['img'] ?>); }
            .terrain-6 { background-image: url(../img/<?= $territories[6]['img'] ?>); }
        </style>
        <h2>Карта</h2>
        <div class="controls">
            <button id="gen-scene" class="poly-btn">Стереть карту</button>
            <button type="submit" id="save" onclick="let data = document.getElementById('data').value; system.save(data);">Сохранить</button>
            <input type="file" id="fileLoad"></input>
            <select id="terrain-select" class="poly-btn">
                <option value="5"><?= $territories[5]['name'] ?></option>
                <option value="0"><?= $territories[0]['name'] ?></option>
                <option value="1"><?= $territories[1]['name'] ?></option>
                <option value="2"><?= $territories[2]['name'] ?></option>
                <option value="3"><?= $territories[3]['name'] ?></option>
                <option value="4"><?= $territories[4]['name'] ?></option>
                <option value="6"><?= $territories[6]['name'] ?></option>
            </select>
            <button id="end">Закончить редактирование</button>
        </div>
        <div id="map-container"></div>
        <textarea id="data"></textarea>
    </main>
</body>
</html>