<?php

class Autor
{
    private string $nome;
    private string $nacionalidade;
    private string $data_nascimento;

    public function __construct(string $nome, string $nacionalidade, string $data_nascimento)
    {
        $this->nome = $nome;
        $this->nacionalidade = $nacionalidade;
        $this->data_nascimento = $data_nascimento;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getNacionalidade(): string
    {
        return $this->nacionalidade;
    }

    public function setNacionalidade(string $nacionalidade): void
    {
        $this->nacionalidade = $nacionalidade;
    }

    public function getDataNascimento(): string
    {
        return $this->data_nascimento;
    }

    public function setDataNascimento(string $data_nascimento): void
    {
        $this->data_nascimento = $data_nascimento;
    }
}


class Livro
{
    private string $titulo;
    private string $editora;
    private int $edicao;
    private string $data_publicacao;
    /** @var Autor[] */
    private array $autores = [];

    public function __construct(
        string $titulo,
        string $editora,
        int $edicao,
        string $data_publicacao,
        array $autores = []
    ) {
        $this->titulo = $titulo;
        $this->editora = $editora;
        $this->edicao = $edicao;
        $this->data_publicacao = $data_publicacao;
        $this->autores = $autores;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function getEditora(): string
    {
        return $this->editora;
    }

    public function setEditora(string $editora): void
    {
        $this->editora = $editora;
    }

    public function getEdicao(): int
    {
        return $this->edicao;
    }

    public function setEdicao(int $edicao): void
    {
        $this->edicao = $edicao;
    }

    public function getDataPublicacao(): string
    {
        return $this->data_publicacao;
    }

    public function setDataPublicacao(string $data_publicacao): void
    {
        $this->data_publicacao = $data_publicacao;
    }

    /** @return Autor[] */
    public function getAutores(): array
    {
        return $this->autores;
    }

    /** @param Autor[] $autores */
    public function setAutores(array $autores): void
    {
        $this->autores = $autores;
    }

    public function adicionarAutor(Autor $autor): void
    {
        $this->autores[] = $autor;
    }
}


class Leitor
{
    private string $nome;
    private string $cpf;

    public function __construct(string $nome, string $cpf)
    {
        $this->nome = $nome;
        $this->cpf = $cpf;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getCpf(): string
    {
        return $this->cpf;
    }

    public function setCpf(string $cpf): void
    {
        $this->cpf = $cpf;
    }
}


class Biblioteca
{
    private string $nome;
    private string $endereco;
    /** @var Livro[] */
    private array $acervo = [];
    /** @var array<int, array{leitor: Leitor, livro: Livro}> */
    private array $emprestimos = [];

    public function __construct(string $nome, string $endereco)
    {
        $this->nome = $nome;
        $this->endereco = $endereco;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getEndereco(): string
    {
        return $this->endereco;
    }

    public function setEndereco(string $endereco): void
    {
        $this->endereco = $endereco;
    }

    /** @return Livro[] */
    public function getAcervo(): array
    {
        return $this->acervo;
    }

    /** @param Livro[] $acervo */
    public function setAcervo(array $acervo): void
    {
        $this->acervo = $acervo;
    }

    public function adicionarLivroAcervo(Livro $livro): void
    {
        $this->acervo[] = $livro;
    }

    public function getEmprestimos(): array
    {
        return $this->emprestimos;
    }

    public function setEmprestimos(array $emprestimos): void
    {
        $this->emprestimos = $emprestimos;
    }

    public function requisitarLivro(Leitor $leitor, Livro $livro): bool
    {
        // Verifica se o livro está no acervo
        if (!in_array($livro, $this->acervo, true)) {
            return false;
        }

        // Verifica se o livro já está emprestado
        foreach ($this->emprestimos as $emprestimo) {
            if ($emprestimo['livro'] === $livro) {
                return false;
            }
        }

        $this->registrarEmprestimo($leitor, $livro);
        return true;
    }

    public function devolverLivro(Leitor $leitor, Livro $livro): bool
    {
        foreach ($this->emprestimos as $indice => $emprestimo) {
            if ($emprestimo['leitor'] === $leitor && $emprestimo['livro'] === $livro) {
                unset($this->emprestimos[$indice]);
                $this->emprestimos = array_values($this->emprestimos); // Reorganiza os índices
                return true;
            }
        }

        return false;
    }

    private function registrarEmprestimo(Leitor $leitor, Livro $livro): void
    {
        $this->emprestimos[] = [
            'leitor' => $leitor,
            'livro' => $livro
        ];
    }
}




$autor = new Autor("Machado de Assis", "Brasileira", "1839-06-21");
$livro = new Livro("Dom Casmurro", "Garnier", 1, "1899-01-01", [$autor]);
$leitor = new Leitor("João Silva", "123.456.789-00");

$biblioteca = new Biblioteca("Biblioteca Central", "Rua Principal, 100");
$biblioteca->adicionarLivroAcervo($livro);

// Realizando empréstimo
if ($biblioteca->requisitarLivro($leitor, $livro)) {
    echo "Empréstimo realizado com sucesso!\n";
}

// Devolvendo o livro
if ($biblioteca->devolverLivro($leitor, $livro)) {
    echo "Livro devolvido com sucesso!\n";
}

?>