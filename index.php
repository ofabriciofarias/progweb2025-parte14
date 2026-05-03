<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mensagemSucesso = false;
if (isset($_SESSION['sucesso'])) {
    $mensagemSucesso = true;
    unset($_SESSION['sucesso']); // Limpa a sessão para não mostrar o toast novamente no próximo refresh
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação no servidor: título e corpo são obrigatórios e não podem ser apenas espaços
    if (!empty(trim($_POST['titulo'])) && !empty(trim($_POST['corpo']))) {
        $mail = new PHPMailer(true);

        try {
            // --- Configurações do Servidor (Exemplo com Gmail) ---
             $mail->isSMTP();
             $mail->Host       = 'smtp.gmail.com';
             $mail->SMTPAuth   = true;
             $mail->Username   = 'ufpa.labex@gmail.com';
             $mail->Password   = 'orjv tent sxie fyvo'; //Use uma chave sua, conforme aprendido em aula
             $mail->Port       = 587;

            // Para testes locais rápidos, você pode usar a função mail() do PHP:
           // $mail->isMail(); 

            // Destinatário e Conteúdo
            $mail->setFrom('naoresponder@progsi2024.com', 'Sistema');
            $mail->addAddress('fabriciosf@ufpa.br'); 
            $mail->isHTML(true);
            $mail->Subject = trim($_POST['titulo']);
            $mail->Body    = trim($_POST['corpo']);

            $mail->send();
            
            // Salva na sessão e redireciona para evitar reenvio em caso de refresh
            $_SESSION['sucesso'] = true;
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } catch (Exception $e) {
            // Trate erros aqui se necessário
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envio de E-mail</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Posicionamento do Toast no canto superior direito */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Container da Mensagem de Sucesso (Toast) -->
    <div class="toast-container">
        <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    Seu e-mail foi enviado com sucesso!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Novo E-mail</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Assunto do e-mail" required>
                            </div>
                            <div class="mb-3">
                                <label for="corpo" class="form-label">Corpo do E-mail</label>
                                <textarea class="form-control" id="corpo" name="corpo" rows="5" placeholder="Escreva sua mensagem aqui..." required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary" id="btnSubmit">
                                    <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                    <span id="btnText">Enviar E-mail</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Lógica para mostrar o spinner durante o envio do formulário
        document.querySelector('form').addEventListener('submit', function() {
            document.getElementById('spinner').classList.remove('d-none');
            document.getElementById('btnText').textContent = ' Enviando...';
            document.getElementById('btnSubmit').disabled = true;
        });

        // Lógica para mostrar o Toast se o PHP confirmar o envio
        <?php if ($mensagemSucesso): ?>
            const toastLiveExample = document.getElementById('liveToast');
            const toast = new bootstrap.Toast(toastLiveExample, { delay: 3000 }); // 3 segundos
            toast.show();
        <?php endif; ?>
    </script>
</body>
</html>