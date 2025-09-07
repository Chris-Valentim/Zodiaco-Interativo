<?php include('layouts/header.php'); ?>
<main class="container flex-grow-1 d-flex align-items-center">
    <div class="row w-100">
        <div class="col-md-6 offset-md-3">
            <div class="glass-card card-animated"> 
              <div class="text-center mb-4">
                  <h5 class="card-title">
                    Insira sua data de nascimento
                  </h5>
                </div>
                <form 
                  id="signo-form" 
                  method="POST" 
                  action="show_zodiac_sign.php"
                >
                    <div class="mb-3">
                        <label for="data_nascimento" class="form-label">
                          Data de Nascimento:
                        </label>
                        <input 
                        type="date" 
                        class="form-control" 
                        id="data_nascimento" 
                        name="data_nascimento" 
                        required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                          Revelar Meu Signo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
