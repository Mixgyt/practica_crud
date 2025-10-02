<?php
    use app\models\PersonaModel;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
</head>
<body>
    <div style="margin: 10px;">
        <?php if(isset($error)){ ?>
            <h2><?= $error ?></h2>
        <?php } ?>
    </div>
    <div style="margin:10px">
        <form action="<?= isset($persona) ? '../edit_p' : 'add_p' ?>" method="post">
            <input type="number" name="id" value="<?= isset($persona) ? $persona->idPersona : '' ?>" hidden>
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" value="<?php echo isset($persona) ? $persona->nombre : ''; ?>">
            <label for="correo">Correo:</label>
            <input type="text" name="correo" value="<?php echo isset($persona) ? $persona->correo : ''; ?>">
            <label for="edad">Edad:</label>
            <input type="number" name="edad" value="<?php echo isset($persona) ? $persona->edad : ''; ?>">
            <label for="genero">Genero:</label>
            <select name="genero" id="genero">
                <option value="Masculino" <?php if(isset($persona)){ echo $persona->genero == 'Masculino' ? 'selected' : ''; }?>>Masculino</option>
                <option value="Femenino" <?php if(isset($persona)){ echo $persona->genero == 'Femenino' ? 'selected' : ''; } ?>>Femenino</option>
            </select>
            <button type="submit"><?= isset($persona) ? 'Actualizar' : 'Enviar' ?></button>
        </form>
    </div>
    <div style="margin: 10px">
    <table border="1">
        <thead>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Edad</th>
            <th>Genero</th>
            <th>Mayor</th>
            <th>Editar</th>
            <th>Eliminar</th>
        </thead>
        <tbody>
            <?php foreach(PersonaModel::getPersonas() as $persona){ ?>
            <tr>
                <td><?= $persona->idPersona ?></td>
                <td><?= $persona->nombre ?></td>
                <td><?= $persona->correo ?></td>
                <td><?= $persona->edad ?></td>
                <td><?= $persona->genero ?></td>
                <td><?php if($persona->edad >= 18){echo "Si";}else{echo "No";} ?></td>
                <td><a href="./edit/<?php echo $persona->idPersona ?>">Editar</a></td>
                <td><a href="./remove/<?php echo $persona->idPersona ?>">Eliminar</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
</body>
</html>