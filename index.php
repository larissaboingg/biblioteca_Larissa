<?php require_once __DIR__.'/../../config/db.php'; ?>
<?php include __DIR__.'/../partials/header.php'; $pdo=pdo();?>
<body>
  <main>
    <div class="menu">
        
      <a href="autores/create.php">
        <button class="botaoInicio">
          <h4>Autores</h4>
        </button>
      </a>

      <a href="emprestimos/create.php">
        <button class="botaoInicio">
          <h4>Emprestimos</h4>
        </button>
      </a>

      <a href="leitores/create.php">
        <button class="botaoInicio">
          <h4>Leitores</h4>
        </button>
      </a>

      <a href="livros/create.php">
        <button class="botaoInicio">
          <h4>Livros</h4>
        </button>
      </a>

    </div>
  </main>
</body>
