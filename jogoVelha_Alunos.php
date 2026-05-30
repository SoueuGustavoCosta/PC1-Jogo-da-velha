<!-- Nome do curso: Ciencia da Computação. Disciplina: Programação de computadores I. Professor: Filipe Costa. Nome do aluno: Gustavo Costa Gomes.  -->

<?php // Abertura da tag PHP.
/*
  Programa Jogo da Velha em PHP
  Instruções: Complete as funções onde consta "Em construção".
  Não altere a estrutura lógica já existente.
*/

session_start(); // Inicia ou recupera uma sessão no servidor, permitindo que as jogadas e o estado do tabuleiro sejam armazenados e lembrados mesmo após a página ser atualizada ou recarregada.

// Constantes
define('LIM', 3); // cria uma constante LIM, com o valor de 3. 
define('JOGADOR', 'J'); // cria uma constante JOGADOR, com o valor de J
define('MAQUINA', 'M'); // cria uma constante MAQUINA, com o valor de M

// Inicialização do Jogo
// if estrutura de condição (SE). 
// ! operador de negação inverte o sentido da pergunta. 
// isset() Função que verifica se uma variavel existe e se foi localizada.
// $_SESSION[] tipo especial de array, variavel global usa para armazenar informações, $_SESSION['jv'] no caso esta guardando a informação 'jv'. 
// função responsavel para por criar um tabuleiro vazio e zerar o placar.

// Resumo do bloco de codigo: Verifica se o jogo ainda não foi iniciado (se não existe o tabuleiro na sessão). Caso não exista, chama a função limpeza() para inicializar o tabuleiro e as variáveis do jogo pela primeira vez.
if (!isset($_SESSION['jv'])) {
    limpeza(); 
}

// Lógica de controle de rotas (Ações do usuário)
// $_GET é um tipo de array que esta armazenando a 'acao', super global do PHP que coleta dados enviados pela URL. Aqui ela esta coletando da URL a informação 'acao'. e o isset verifica se exite e se foi localizado 'acao'.
// && operador logico que significa E.
// Resumo do bloco de codigo: Verifica se houve alguma interação do usuário via URL. Se a ação for 'reiniciar', chama a função limpeza que reinicia o jogo; se não, se for 'jogar' E captura as coordenadas da linha (l) E da coluna (c) clicadas e chama a função jogadorJoga.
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
    //cria um tabuleiro 3 por 3 preenchido com '0' usando a constante LIM.
    //O array_fill cria um array de 0 ate LIM que é 3 preenchedo um outro array de 0 até LIM
    $_SESSION['jv'] = array_fill(0, LIM, array_fill(0, LIM, '0')); //cria uma array començando o indice 0, com 3 quantidades (LIM), e o valor é uma array que começa no indice 0, com 3 quantidades e o valor é '0' isso da a matriz 3 por 3 do jogo da velha.
    //Define que o status de vitoria é 0 (jogo em andamento)
    $_SESSION['vitoria'] = 0;
    // Exemplo de estrutura: $_SESSION['jv'] = array_fill(0, LIM, array_fill(0, LIM, '0'));
}

/**
 * Função que verifica se houve ganhador.
 * @param char $jog (J ou M)
 * @return int (1 para vitória, 0 para continuar)
 */
function velha($jog) {
    $tab = $_SESSION['jv']; //uma variavel que recebe $_SESSION['JV'] que é a tabela, 

    // entra no laço e verifica as linhas e colunas, e para     
    for ($i=0 ; $i<LIM ; $i++){
        //Verifica a linha $i
        if ($tab[$i][0] == $jog && $tab[$i][1] == $jog && $tab[$i][2] == $jog){
        return 1; // retorna vitoria
        } 
        //Verifica a coluna $i
        if ($tab[0][$i] == $jog && $tab[1][$i] == $jog && $tab[2][$i] == $jog){
            return 1; // retorna vitoria
        }   
        
    }
    // verifiaca a diagonal da esquerda para a direita.
    if ($tab[0][0] == $jog && $tab[1][1] == $jog && $tab[2][2] == $jog){
    return 1; // retorna vitoria.
    }
    //verifica a diagonal da direita para a esquerda. 
    if($tab[0][2] == $jog && $tab[1][1] == $jog && $tab[2][0] == $jog){
    return 1; //retorna vitoria.
    }

    return 0; // para continuar jogando.
}

/**
 * Verifica se a posição da matriz já foi selecionada.
 * @return int (1 se ocupada, 0 se livre)
 */
function posicao($l, $c) {
    // Verifica se na posição $l e $c é diferente de 0.
    if($_SESSION['jv'][$l][$c] !== '0'){
        return 1; //Retorna 1 para informa se a posição está ocupada.
    } 
    else{
        return 0; // Retorna 0 informandoque a posição esta livre para jogar.
    }
}

/**
 * Executa a jogada do usuário com base nos cliques na tabela.
 */
// Resumo do bloco: Processa a jogada, primeiro verifica se o jogo já acabou ou se a posição escolhida está ocupada. Se a jogada for válida, marca o tabuleiro e verifica se o jogador venceu; caso não tenha vencido, passa a vez para a máquina jogar.
function jogadorJoga($l, $col) { // Define uma função jogadorjoga(), que recebe dois dados $l e $col.
    if ($_SESSION['vitoria'] != 0) return; // o if verifica se a super global $_SESSION['vitoria'] for diferente de 0, chama a função return que para e impede de jogar. se a $_SESSION for 1 JOGAR venceu se for 2 MAQUINA venceu.

    if (posicao($l, $col) == 0) { // consulta a função posição para ver se esta livre (com 0), se estiver livre $_SESSION marca com J a determinada lina $l e coluna $col 
        $_SESSION['jv'][$l][$col] = JOGADOR;    
        if (velha(JOGADOR)) { // este if chama  função velha para verificar se a ultima jogada completou a linha, coluna ou diagona, se completou JOGADOR VENCEU.   
            $_SESSION['vitoria'] = 1; // Jogador venceu
        } else { // Se não, chama a função velha, maquinaJoga. 
            maquinaJoga();
        }
    }
}

/**
 * Lógica da jogada da máquina (aleatória).
 */
function maquinaJoga() {
    // Dica: Usar rand(0, 2) para linha e coluna
    if ($_SESSION['vitoria'] !=0) return; // continua o jogo se ninguem tiver vencido.
    // bloco de codigo contando quantas casas ainda estão vazias, e impedindo de ficar trava do no while. se não tiver casas chama a função limpeza.
    $vazias = 0; // variavel recebendo atribuição de 0.
    foreach ($_SESSION['jv'] as $linha){ // para cada indice de $_SESSION['jv'] escreva em $linhas.
        foreach ($linha as $casa){  // para cada $linha escreva na variavel $casa.
            if ($casa == '0') $vazias++; // se $casa for igual a '0', a variavel $vazias recebe mais um. 
        }
    }
    if ($vazias == 0){ // se $vazias for igual a zero, chama a função limpeza, para que não fique travado no loop infito do while.
        return limpeza();
    }
    $jogadaFeita = false; // Uma nova varialvel, que enquanto for false, permanece no laço, quando a maquina jogar  a variavel recebe true e sai do laço.

    //o laço de repetição ajuda encontrar uma posição livre, enquanto não encontra uma posição livre, permanece no laço.
    while (!$jogadaFeita){
        $l = rand(0,2); // Sorteia linha entre 0 e 2
        $c = rand(0,2); // Sorteia coluna entre 0 e 2
        // chama a função posição para ver se a casa esta livre
        if (posicao($l, $c) == 0){ 
            $_SESSION['jv'][$l][$c] = MAQUINA; // Marca a jogada da maquina com M
            $jogadaFeita = true; // sai do laço while

            // após a função posição, chama a função velha e verifica se a maquina venceu.
            if (velha(MAQUINA)){
                $_SESSION["vitoria"] = 2; //  2 ja esta definido como vitoria da maquina. 
            }
        }
    }
}

?> <!--fechamento da tag do PHP. -->
<!-- Aqui começa a estrutura de cogido HTML5 -->
<!DOCTYPE html> <!-- -->
<html lang="pt-br"> <!-- Define o idioma português pt-br -->
<head> <!-- tag da configuração (cabeça do html5)  -->
    <meta charset="UTF-8"> <!--garante que os acentos apareçam corretamente, por causa do idioma -->
    <title>Jogo da Velha - Programação I</title> <!-- taga de titlo do site, aparece no topo da janela de navegação -->
    <style> /* tag de estilização */
        table { border-collapse: collapse; margin: 20px auto; } /* desenha a  tabela com um pequeno espaço entre borda e celula e define o espaço de 20px */
        td { width: 60px; height: 60px; border: 2px solid #333; text-align: center; font-size: 24px; font-family: sans-serif; } /* td tag de tabela definindo dimessões de 60px, borda solida na cor grafite e mo centro */
        a { text-decoration: none; display: block; line-height: 60px; color: #007bff; } /*personalizando a tag a de link (ancora), removendo as linhas que o navegador sublinha e deixa a cor azul,   */
        .msg { text-align: center; font-weight: bold; } /* .msg indica uma estilização a qualquer classe, move o texto para o centro e aplica negrito. */
    </style> <!--fechamento da tag de estilização -->
</head> <!-- fechamento da tag de cabeça -->
<body> <!-- abertura da tag de corpo o que fica visivel no site-->

    <h2 style="text-align:center;">Jogo da Velha - Prof. Filipe Costa</h2> <!-- tag de titulo, e centralizando o texto -->

    <div class="msg"> <!-- abertura da tag de divisão, classificada como mensagem -->
        <?php 
            if ($_SESSION['vitoria'] == 1) echo "VOCÊ VENCEU!"; // se a array da $_SESSION['vitoria'] igual a 1 vitoria do jogador 
            elseif ($_SESSION['vitoria'] == 2) echo "A MÁQUINA VENCEU!"; // se não, sea array da $_SESSION['vitoria'] igual a 2 vitoria da maquina 
            else echo "Sua vez de jogar!"; //se não contiua a o jogo.
        ?>
    </div> <!-- Fechamento da tag de divisão -->

    <table> <!-- abertura da tag de tabela -->
        <?php for ($i = 0; $i < LIM; $i++): ?> <!-- laço de repetição for que vai estruturar uma linhas da tabela -->
            <tr> <!-- linha da tabela -->
                <?php for ($j = 0; $j < LIM; $j++): ?> <!--laço de repetição for que vai estruturae as colunas da tabela -->
                    <td> <!-- dado da tabela -->
                        <?php if ($_SESSION['jv'][$i][$j] == '0' && $_SESSION['vitoria'] == 0): ?> <!--  se a tag $_SESSION['jv'][$i][$j] dor igual a '0' E $_SESSION['vitoria'] igual a 0 o jogo continua,dando duas condições para execusão do if.-->
                            <a href="?acao=jogar&l=<?php echo $i; ?>&c=<?php echo $j; ?>">?</a> <!-- Cria um link dinâmico para cada casa vazia do tabuleiro. Ao clicar, ele envia via método GET a ação de jogar e as coordenadas exatas (linha e coluna) da célula para o PHP, permitindo que a função jogadorJoga identifique onde o usuário clicou  -->
                        <?php else: ?> <!-- se a condição não for satisfeita. -->
                            <?php echo ($_SESSION['jv'][$i][$j] == '0') ? "" : $_SESSION['jv'][$i][$j]; ?> <!-- Utiliza um operador ternário para controlar a exibição de caracteres na célula: se a posição estiver vazia ('0'), nada é exibido (permitindo a visualização do link de jogada); caso contrário, exibe o símbolo do jogador (J ou M) que ocupa aquela coordenada.-->
                        <?php endif; ?> <!-- encerramento do if -->
                    </td> <!-- fechamento do dado da tabela -->
                <?php endfor; ?> <!-- encerramento do for que o laço de repetição da linha da tabela-->
            </tr> <!-- fechamento da linha da tabela -->
        <?php endfor; ?> <!-- encerramento do laço de repetição da coluna da tabela -->
    </table> <!-- Fechamento da tag da tabela -->

    <div style="text-align:center;"> <!-- Abertura da tag de divisão -->
        <a href="?acao=reiniciar">Reiniciar Jogo</a> <!-- Link de referencia Reiniciar o jogo, que comunica na url e chama a função limpeza ao ser clicado. -->
    </div>

</body> <!-- Fechamento da tag de corpo -->
</html> <!-- fechamento da tag HTML5 -->