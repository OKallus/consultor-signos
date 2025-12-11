<?php include('header.php'); ?>
<div class="container mt-5">
    <h1 class="text-center mb-4">Descubra seu Signo</h1>
    <div class="card bg-secondary text-light p-4 mx-auto" style="max-width: 400px;">
        <form id="signo-form" method="POST" action="show_zodiac_sign.php">
            <div class="mb-3">
                <label for="data_nascimento" class="form-label">Data de Nascimento:</label>
                <input type="date" class="form-control" name="data_nascimento" required>
            </div>
            <button type="submit" class="btn btn-light w-100">Ver meu signo</button>
        </form>
    </div>
</div>
</body>
</html>