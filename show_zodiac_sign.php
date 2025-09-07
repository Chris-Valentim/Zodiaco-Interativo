<?php include('layouts/header.php'); ?>
  <main class="container">
      <?php
      if (isset($_POST['data_nascimento']) && !empty($_POST['data_nascimento'])) {
          
          $data_nascimento_str = $_POST['data_nascimento'];
          $signos = simplexml_load_file(filename: "signos.xml");

          $timestamp_nascimento = strtotime(datetime: $data_nascimento_str);
          $dia_nascimento = (int)date(format: 'd', timestamp: $timestamp_nascimento);
          $mes_nascimento = (int)date(format: 'm', timestamp: $timestamp_nascimento);

          $signo_encontrado = null;

          foreach ($signos->signo as $signo) {
              list($dia_inicio, $mes_inicio) = explode(separator: '/', string: (string)$signo->dataInicio);
              list($dia_fim, $mes_fim) = explode(separator: '/', string: (string)$signo->dataFim);

              $dia_inicio = (int)$dia_inicio;
              $mes_inicio = (int)$mes_inicio;
              $dia_fim = (int)$dia_fim;
              $mes_fim = (int)$mes_fim;

              if (
                  ($mes_nascimento == $mes_inicio && $dia_nascimento >= $dia_inicio) || 
                  ($mes_nascimento == $mes_fim && $dia_nascimento <= $dia_fim) ||
                  ($mes_nascimento > $mes_inicio && $mes_nascimento < $mes_fim) ||
                  ($mes_inicio > $mes_fim && ($mes_nascimento > $mes_inicio || $mes_nascimento < $mes_fim))
              ) {
                  $signo_encontrado = $signo;
                  break;
              }
          }

        if ($signo_encontrado) {
  ?>
      <div class="card zodiac-card glass-card text-center card-animated"> 
        <div class="card-body">
            <h3 class="fw-light">Seu signo é...</h3>
            <h1 class="card-title">
              <?php echo $signo_encontrado->signoNome; ?>
            </h1>
            <p class="card-text text-muted">
                (<?php echo $signo_encontrado->dataInicio; ?> a <?php echo $signo_encontrado->dataFim; ?>)
            </p>
            <hr class="w-50 mx-auto my-4">
            <p class="card-text fs-5">
              <?php echo $signo_encontrado->descricao; ?>
            </p>
        </div>
        <div class="card-footer bg-transparent border-top-0 pb-4">
            <a href="index.php" class="btn btn-outline-light">Verificar outra data</a>
        </div>
      </div>
  <?php
          } else {
              echo '<div class="alert alert-danger" role="alert">Não foi possível determinar o seu signo. Por favor, tente novamente.</div>';
          }

      } else {
          echo '<div class="alert alert-warning" role="alert">Por favor, informe uma data de nascimento na <a href="index.php">página inicial</a>.</div>';
      }
      ?>
  </main>
