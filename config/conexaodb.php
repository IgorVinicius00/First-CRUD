<?php

// Criação da classe responsável pela conexão com o banco
class Conexao {

    // Variável estática que vai armazenar a conexão única (Singleton)
    private static $instancia;

    // Construtor privado impede que alguém use "new Conexao()"
    // Isso força o uso do método getConexao()
    private function __construct(){}

    // Método público e estático para acessar a conexão
    public static function getConexao(){

        // Verifica se a conexão ainda não foi criada
        if (!self::$instancia){

            try {
                // Dados de conexão com o banco
                $host = "localhost";   // servidor do banco
                $banco = "crud";       // nome do banco de dados
                $usuario = "root";     // usuário do banco
                $senha = "";           // senha do banco

                // DSN = string de conexão usada pelo PDO
                $dsn = "mysql:host=$host;dbname=$banco;charset=utf8";

                // Cria a conexão com o banco usando PDO
                self::$instancia = new PDO($dsn, $usuario, $senha);

                // Configura o PDO para mostrar erros (muito importante)
                self::$instancia->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Define o padrão de retorno como array associativo
                self::$instancia->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            } catch (PDOException $e) {

                // Se der erro na conexão, ele para tudo e mostra a mensagem
                die("Erro na conexão: " . $e->getMessage());
            }
        }

        // Retorna a conexão (já criada ou reutilizada)
        return self::$instancia;
    }
}
?>