<?php
/*
  Programa Jogo da Velha em PHP
  Instruções: Complete as funções onde consta "Em construção".
  Não altere a estrutura lógica já existente.
*/

session_start();

// Constantes
define('LIM', 3);
define('JOGADOR', 'J');
define('MAQUINA', 'M');

// Inicialização do Jogo
if (!isset($_SESSION['jv'])) {
    limpeza();
}

// Lógica de controle de rotas (Ações do usuário)
if (isset($_GET['acao'])) {
    if ($_GET['acao'] == 'reiniciar') {
        limpeza();
    } elseif ($_GET['acao'] == 'jogar' && isset($_GET['l']) && isset($_GET['c'])) {
        jogadorJoga((int)$_GET['l'], (int)$_GET['c']);
    }
}

// --- PROCEDIMENTOS E FUNÇÕES PARA OS ALUNOS COMPLETAREM ---

/**
 * Procedimento utilizado para limpeza da matriz, colocando '0' em todas as posições.
 * Deve também reiniciar as variáveis de sessão: 'vitoria', 'empate' e 'turno'.
 */
function limpeza() {
    echo "";
    // Exemplo de estrutura: $_SESSION['jv'] = array_fill(0, LIM, array_fill(0, LIM, '0'));
}

/**
 * Função que verifica se houve ganhador.
 * @param char $jog (J ou M)
 * @return int (1 para vitória, 0 para continuar)
 */
function velha($jog) {
    echo "Em construção........";
    return 0;
}

/**
 * Verifica se a posição da matriz já foi selecionada.
 * @return int (1 se ocupada, 0 se livre)
 */
function posicao($l, $c) {
    echo "Em construção........";
    return 0;
}

/**
 * Executa a jogada do usuário com base nos cliques na tabela.
 */
function jogadorJoga($l, $col) {
    if ($_SESSION['vitoria'] != 0) return;

    if (posicao($l, $col) == 0) {
        $_SESSION['jv'][$l][$col] = JOGADOR;
        if (velha(JOGADOR)) {
            $_SESSION['vitoria'] = 1; // Jogador venceu
        } else {
            maquinaJoga();
        }
    }
}

/**
 * Lógica da jogada da máquina (aleatória).
 */
function maquinaJoga() {
    // Dica: Usar rand(0, 2) para linha e coluna
    echo "Em construção........";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Jogo da Velha - Programação I</title>
    <style>
        table { border-collapse: collapse; margin: 20px auto; }
        td { width: 60px; height: 60px; border: 2px solid #333; text-align: center; font-size: 24px; font-family: sans-serif; }
        a { text-decoration: none; display: block; line-height: 60px; color: #007bff; }
        .msg { text-align: center; font-weight: bold; }
    </style>
</head>
<body>

    <h2 style="text-align:center;">Jogo da Velha - Prof. Filipe Costa</h2>

    <div class="msg">
        <?php 
            if ($_SESSION['vitoria'] == 1) echo "VOCÊ VENCEU!";
            elseif ($_SESSION['vitoria'] == 2) echo "A MÁQUINA VENCEU!";
            else echo "Sua vez de jogar!";
        ?>
    </div>

    <table>
        <?php for ($i = 0; $i < LIM; $i++): ?>
            <tr>
                <?php for ($j = 0; $j < LIM; $j++): ?>
                    <td>
                        <?php if ($_SESSION['jv'][$i][$j] == '0' && $_SESSION['vitoria'] == 0): ?>
                            <a href="?acao=jogar&l=<?php echo $i; ?>&c=<?php echo $j; ?>">?</a>
                        <?php else: ?>
                            <?php echo ($_SESSION['jv'][$i][$j] == '0') ? "" : $_SESSION['jv'][$i][$j]; ?>
                        <?php endif; ?>
                    </td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>

    <div style="text-align:center;">
        <a href="?acao=reiniciar">Reiniciar Jogo</a>
    </div>

</body>
</html>