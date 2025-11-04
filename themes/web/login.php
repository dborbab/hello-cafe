<?php
    echo $this->layout("_theme");
?>
<link rel="stylesheet" href="/mvc-project-tarde/themes/web/assets/css/login.css">
<?php
  $this->start("specific-script");
?>
<script type="module" src="<?= url("assets/js/web/login.js"); ?>" defer></script>
<?php
$this->end();
?>

<body>
    <div class="container">
        <section class="forms" id="registro">
            <form id="formLogin">
                <h2>Faça seu login!</h2>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <label for="password">Senha:</label>
                <input type="password" id="password" name="password" required>
                <button id="submit" type="submit">ENTRAR</button>
                <a href="<?= url("web/rp"); ?>">Esqueceu a senha?</a>
            </form>
        </section>
        <div id="toast-container""></div>
    </div> 
</body>