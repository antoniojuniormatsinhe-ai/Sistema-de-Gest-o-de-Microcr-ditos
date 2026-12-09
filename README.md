# Sistema de Gestão de Microcréditos

Aplicação web desenvolvida em **Laravel** e **MySQL** para gestão operacional e financeira de microcréditos, incluindo controlo de clientes, cálculo de juros e mora, emissão de contratos em PDF e acompanhamento de pagamentos.

## Funcionalidades Principais

* **Gestão de Clientes e Garantias:** Registo completo de mutuários, documentos de identificação e armazenamento local de garantias e contratos assinados.
* **Controlo de Empréstimos:** Criação e acompanhamento de créditos com cálculo automático de juros e mora diária por atraso.
* **Gestão de Pagamentos:** Registo de amortizações, liquidação de parcelas e histórico financeiro detalhado por cliente.
* **Emissão de Contratos:** Geração automática de contratos de crédito em formato PDF prontos para impressão e assinatura (DomPDF).
* **Autenticação e Segurança:** Registo tradicional com verificação por e-mail e início de sessão integrado com Google OAuth.
* **Comunicação e Suporte:** Preparado para lembretes automáticos via WhatsApp e integração de atendimento em tempo real via widget Chatwoot.
* **Base para API REST:** Estrutura compatível com Laravel Sanctum para futura ligação a aplicações móveis (Flutter).

## Tecnologias Utilizadas

* **Back-end:** PHP 8.x, Laravel 12/13
* **Front-end:** Blade, Tailwind CSS / Bootstrap, JavaScript
* **Base de Dados:** MySQL / MariaDB
* **Bibliotecas & Integrações:** Laravel Socialite (Google OAuth), DomPDF, Chatwoot SDK

## Requisitos do Ambiente

* PHP >= 8.2 com extensões `BCMath`, `Ctype`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PDO`, `Tokenizer`, `XML` e `GD`
* Composer
* Node.js e NPM
* Servidor de base de dados MySQL ou MariaDB
* Suporte a Cron Jobs (para tarefas agendadas e notificações)

## Instalação Local

1. **Clonar o repositório:**
   ```bash
   git clone [https://github.com/seu-utilizador/microcreditos.git](https://github.com/seu-utilizador/microcreditos.git)
   cd microcreditos
Instalar as dependências do PHP e do Front-end:

Bash
composer install
npm install && npm run build
Configurar o ficheiro de ambiente:

Bash
cp .env.example .env
php artisan key:generate
Configurar a base de dados e credenciais no ficheiro .env:

Fragmento do código
APP_NAME="Sistema de Microcréditos"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=microcreditos
DB_USERNAME=root
DB_PASSWORD=

GOOGLE_CLIENT_ID=seu_client_id
GOOGLE_CLIENT_SECRET=seu_client_secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
Executar as migrações e criar a ligação simbólica de armazenamento:

Bash
php artisan migrate
php artisan storage:link
Iniciar o servidor de desenvolvimento:

Bash
php artisan serve
Notas de Produção e Desempenho
Otimização de Cache: Em ambiente de produção, execute php artisan config:cache, php artisan route:cache e php artisan view:cache para reduzir o consumo de CPU.

Tarefas Agendadas: Configure o Cron do servidor para executar o agendador do Laravel a cada minuto:

Bash
* * * * * cd /caminho-para-o-projecto && php artisan schedule:run >> /dev/null 2>&1
Armazenamento: Garanta permissões de escrita nas pastas storage/ e bootstrap/cache/.

Licença
Este projecto destina-se a uso privado e gestão interna de operações de microcrédito.
