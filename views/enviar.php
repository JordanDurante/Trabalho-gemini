<h1>Enviar Arquivo</h1>
<p>Selecione um arquivo para enviar.</p>

<form action="/upload" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="arquivo" class="form-label">Selecione o arquivo:</label>
        <input type="file" name="arquivo" id="arquivo" class="form-control-file" required>
    </div>
    <button type="submit" class="btn">Enviar</button>
</form>

<a href="/" class="btn btn-secondary">Voltar</a>
