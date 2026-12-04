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

$biblioteca = new Biblioteca("Biblioteca Central", "Rua Principal, 100");
$leitores = [];

while (true) {
    echo "\n=== MENU DA BIBLIOTECA ===\n";
    echo "1 - Cadastrar Livro no Acervo\n";
    echo "2 - Cadastrar Leitor\n";
    echo "3 - Realizar Empréstimo\n";
    echo "4 - Devolver Livro\n";
    echo "5 - Listar Acervo\n";
    echo "0 - Sair\n";
    
    $opcao = readline("Escolha uma opção: ");

    if ($opcao === '1') {
        $nomeAutor = readline("Nome do autor: ");
        $nacAutor = readline("Nacionalidade: ");
        $nascAutor = readline("Data de nascimento: ");
        $autor = new Autor($nomeAutor, $nacAutor, $nascAutor);

        $titulo = readline("Título do livro: ");
        $editora = readline("Editora: ");
        $edicao = (int) readline("Edição (número): ");
        $pub = readline("Data de publicação: ");
        
        $livro = new Livro($titulo, $editora, $edicao, $pub, [$autor]);
        $biblioteca->adicionarLivroAcervo($livro);
        echo "Livro '$titulo' adicionado ao acervo!\n";

    } elseif ($opcao === '2') {
        $nome = readline("Nome do leitor: ");
        $cpf = readline("CPF: ");
        $leitores[] = new Leitor($nome, $cpf);
        echo "Leitor '$nome' cadastrado!\n";

    } elseif ($opcao === '3') {
        $acervo = $biblioteca->getAcervo();
        if (empty($acervo) || empty($leitores)) {
            echo "Cadastre pelo menos um livro e um leitor primeiro.\n";
            continue;
        }

        foreach ($leitores as $i => $l) echo "[$i] " . $l->getNome() . "\n";
        $idxLeitor = (int) readline("Número do leitor: ");

        foreach ($acervo as $i => $liv) echo "[$i] " . $liv->getTitulo() . "\n";
        $idxLivro = (int) readline("Número do livro: ");

        if ($biblioteca->requisitarLivro($leitores[$idxLeitor], $acervo[$idxLivro])) {
            echo "Empréstimo realizado com sucesso!\n";
        } else {
            echo "Erro: Livro indisponível ou não encontrado.\n";
        }

    } elseif ($opcao === '4') {
        $emprestimos = $biblioteca->getEmprestimos();
        if (empty($emprestimos)) {
            echo "Nenhum empréstimo ativo.\n";
            continue;
        }

        foreach ($emprestimos as $i => $emp) {
            echo "[$i] " . $emp['livro']->getTitulo() . " -> " . $emp['leitor']->getNome() . "\n";
        }
        $idx = (int) readline("Número do empréstimo para devolver: ");

        $sucesso = $biblioteca->devolverLivro(
            $emprestimos[$idx]['leitor'],
            $emprestimos[$idx]['livro']
        );
        echo $sucesso ? "Livro devolvido com sucesso!\n" : "Erro ao devolver.\n";

    } elseif ($opcao === '5') {
        foreach ($biblioteca->getAcervo() as $liv) {
            echo "- " . $liv->getTitulo() . " (" . $liv->getEditora() . ")\n";
        }

    } elseif ($opcao === '0') {
        echo "Encerrando sistema...\n";
        break;
    }
}

?>