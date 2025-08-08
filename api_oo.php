<?php
require_once 'bd.php';

class CarroServico
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function criar($dados)
    {
        try {
            $preco = str_replace(',', '.', $dados['preco']);
            $sql = 'INSERT INTO carros (marca, modelo, ano, preco, imagem_urlr) VALUES (:marca, :modelo, :ano, :preco, :imagem_url)';
            $stmt = $this->pdo->prepare($sql);

            $stmt->bindParam(':marca', $dados['marca']);
            $stmt->bindParam(':modelo', $dados['modelo']);
            $stmt->bindParam(':ano', $dados['ano']);
            $stmt->bindParam(':preco', $preco);
            $stmt->bindParam(':imagem_url', $dados['imagem_url']);

            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function excluir($id)
    {
        try {
            $sql = 'DELETE FROM carros WHERE id = :id';
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function listar()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM carros ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function listarCarros()
    {
        global $pdo;
        $servico = new CarroServico($pdo);
        return $servico->listar();
    }
}
$acao = $_REQUEST['acao'] ?? '';
$carroServico = new CarroServico($pdo);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $acao == 'criar') {
    $carroServico->criar($_POST);
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET'&& $acao == 'excluir') {
    $carroServico->excluir($_GET['id']);
    header('Location: index.php');
    exit;
}
    ?>