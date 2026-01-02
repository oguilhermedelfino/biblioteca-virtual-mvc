# biblioteca-virtual-mvc
Sistema de gerenciamento de biblioteca com controle de empréstimos, estoque automático e acessibilidade (VLibras). Desenvolvido em PHP e PostgreSQL.
<p align="center">
  📚
</p>

<h1 align="center">
  Biblioteca Virtual
</h1>

<p align="center">
  Sistema de Gerenciamento Bibliotecário desenvolvido em <strong>PHP</strong> e <strong>PostgreSQL</strong>, focado em acessibilidade, controle de acervo e organização de empréstimos.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/php-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/postgresql-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL">
  <img src="https://img.shields.io/badge/acessibilidade-VLibras-00629B?style=for-the-badge" alt="VLibras">
  <img src="https://img.shields.io/badge/status-concluído-success?style=for-the-badge" alt="Status">
</p>

---

## 💡 Sobre a Jornada

Este projeto possui um valor especial: foi o **marco inicial da minha evolução como desenvolvedor Backend**.

Realizado durante o curso técnico de Desenvolvimento de Sistemas (2024), este software foi construído ao longo de **4 Sprints**, servindo como laboratório prático para conceitos fundamentais:

- ⏱️ **Gestão de Prazos:** Aprendi na prática a importância da disciplina e organização para cumprir o cronograma de entregas de cada Sprint.
- 🤝 **Trabalho em Equipe:** Colaboração ágil e divisão estratégica de tarefas.
- 🧩 **Padrões de Projeto:** Aplicação de MVC (Model-View-Controller) e separação de responsabilidades.
- 🚀 **Fundamentos Web:** Primeiro contato robusto com a linguagem PHP e a persistência de dados via SQL.

O objetivo foi criar um ambiente digital que não apenas facilitasse o acesso ao conhecimento, mas também promovesse a inclusão social através de ferramentas de acessibilidade.

---

## 🚀 Tecnologias Utilizadas

- <strong>PHP (Nativo)</strong><br>
  Responsável por toda a regra de negócio, gerenciamento de sessões (Login/Logout) e comunicação segura com o banco via PDO.

- <strong>PostgreSQL</strong><br>
  Banco de dados relacional robusto utilizado para persistir informações de leitores, acervo, empréstimos e administradores.

- <strong>HTML5 & CSS3</strong><br>
  Interface estruturada semanticamente e estilizada com CSS modular, garantindo uma navegação limpa e intuitiva.

- <strong>VLibras</strong><br>
  Integração com widget de acessibilidade digital, traduzindo conteúdos para a Língua Brasileira de Sinais (Libras).

---

## 📋 Funcionalidades

O sistema digitaliza o fluxo completo de uma biblioteca física:

- 🔐 <strong>Controle de Acesso e Segurança</strong><br>
  Sistema de autenticação que protege as rotas administrativas. Apenas funcionários logados podem gerenciar o acervo.

- 👥 <strong>Gestão de Usuários (Regra de Negócio)</strong><br>
  Por ser um sistema corporativo interno, <strong>não há auto-cadastro público</strong>. O registro de novos funcionários é realizado manualmente por um administrador, garantindo que apenas pessoas autorizadas tenham acesso ao sistema.

- 📚 <strong>Catálogo & Acervo</strong><br>
  Visualização detalhada dos livros, incluindo ISBN, autor, gênero, editora e classificação indicativa.

- 🔄 <strong>Fluxo Inteligente de Empréstimos</strong><br>
  - **Saída:** Ao registrar um empréstimo, o sistema baixa automaticamente o estoque do livro.
  - **Devolução:** Ao processar o retorno, o livro é reintegrado imediatamente ao saldo disponível.

- ♿ <strong>Acessibilidade Nativa</strong><br>
  Inclusão digital garantida através do plugin VLibras em todas as telas.

---

## 🏗️ Estrutura do Projeto

O código foi organizado seguindo o padrão MVC para facilitar a manutenção e escalabilidade:

```text
sistema-biblioteca/
├── actions/      # Controladores: Processamento de formulários (Salvar, Excluir, Autenticar)
├── assets/       # Front-end: Arquivos estáticos (CSS, Imagens, JS)
├── config/       # Configuração: Conexão com o Banco de Dados (PDO)
├── database/     # SQL: Scripts para criação das tabelas (Schema)
└── views/        # Interface: Telas e formulários visíveis ao usuário
```

---

## 🛠️ Como Executar o Projeto

---

### 1️⃣ Pré-requisitos

- Servidor Web (Apache/XAMPP ou PHP Built-in Server)

- PostgreSQL instalado

---

### 2️⃣ Configuração do Banco de Dados

Crie um banco de dados no PostgreSQL chamado sistema_biblioteca_db e execute o script de estruturação:

- Abra seu gerenciador SQL (pgAdmin ou DBeaver).

- Execute o conteúdo do arquivo database/schema.sql.

---

### 3️⃣ Configuração da Conexão

Abra o arquivo config/conexao.php e ajuste as credenciais conforme seu ambiente

---

### 4️⃣ Executar a Aplicação

Para testar localmente, você pode usar o servidor embutido do PHP. Na raiz do projeto, execute:

```bash
php -S localhost:8000
```

Acesse em seu navegador: <strong>http://localhost:8000</strong>

---

## 👤 Autor

Desenvolvido por <strong>Guilherme Delfino</strong>