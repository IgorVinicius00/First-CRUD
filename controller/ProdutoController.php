<?php

// Importa a conexão com caminho seguro
require __DIR__ . '/../config/conexaodb.php';

// Classe que controla as ações do produto
class ProdutoController
{

    // ========================
    // CREATE (SALVAR PRODUTO)
    // ========================
    public function salvar($nome, $preco, $quantidade)
    {
        $con = Conexao::getConexao();

        // SQL com segurança (evita SQL Injection)
        $sql = "INSERT INTO produto (nome, preco, quantidade) VALUES (?, ?, ?)";

        $stmt = $con->prepare($sql);
        $stmt->execute([$nome, $preco, $quantidade]);
    }

    // ========================
    // READ (LISTAR PRODUTOS)
    // ========================
    public function listar()
    {
        $con = Conexao::getConexao();

        $sql = "SELECT * FROM produto";

        $stmt = $con->query($sql);

        // Retorna todos os produtos
        return $stmt->fetchAll();
    }

    // ========================
    // DELETE (EXCLUIR)
    // ========================
    public function excluir($id)
    {
        $con = Conexao::getConexao();

        $sql = "DELETE FROM produto WHERE id = ?";

        $stmt = $con->prepare($sql);
        $stmt->execute([$id]);
    }

    // ========================
    // BUSCAR POR ID (EDITAR)
    // ========================
    public function buscarPorId($id)
    {
        $con = Conexao::getConexao();

        $sql = "SELECT * FROM produto WHERE id = ?";

        $stmt = $con->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(); // retorna um único produto
    }

    // ========================
    // UPDATE (ATUALIZAR)
    // ========================
    public function atualizar($id, $nome, $preco, $quantidade)
    {
        $con = Conexao::getConexao();

        // SQL CORRIGIDA
        $sql = "UPDATE produto SET nome=?, preco=?, quantidade=? WHERE id=?";

        $stmt = $con->prepare($sql);
        $stmt->execute([$nome, $preco, $quantidade, $id]);
    }
}
?>