# 🚀 CRUD de Usuários - Nuxt + WordPress REST API

Projeto desenvolvido como teste técnico utilizando:

- Frontend: Nuxt 3 + Vue 3 + Pinia
- Backend: WordPress (Custom REST API Plugin)
- Banco: MySQL
- Docker: Ambiente completo com docker-compose

---

## 📌 Funcionalidades

- ✅ Cadastro de usuários
- ✅ Listagem de usuários
- ✅ Edição de usuários
- ✅ Exclusão de usuários
- ✅ Upload de imagem (base64)
- ✅ Máscara de CPF
- ✅ Responsividade (Desktop + Mobile)
- ✅ Integração completa com WordPress REST API

---

## 🧱 Estrutura do Projeto


/backend → WordPress + Plugin customizado
/frontend → Nuxt (Vue + Pinia)
docker-compose.yml → sobe tudo com 1 comando


---

## ⚙️ Configuração do Ambiente

### 🔥 Subir projeto com Docker

```bash
docker compose up -d
🌐 Acessos
🔐 WordPress Admin
URL: http://localhost:8000/wp-admin
Usuário: admin
Senha: admin!@#$%&123
Email: teste@teste.com
🔌 API REST
GET    /?rest_route=/custom/v1/usuarios
POST   /?rest_route=/custom/v1/usuarios
PUT    /?rest_route=/custom/v1/usuarios/{id}
DELETE /?rest_route=/custom/v1/usuarios/{id}

Exemplo:

http://localhost:8000/?rest_route=/custom/v1/usuarios
💻 Frontend

Subir o Docker na pasta raiz do projeto:

docker compose up


Rodar dentro da pasta:

cd frontend
yarn install
yarn dev

Acesse:

http://localhost:3000

(ou a porta aleatória que o Nuxt indicar)

🧠 Decisões Técnicas
🔹 WordPress como backend

Foi criado um plugin customizado:

wp-content/plugins/usuarios-api.php

Com endpoints REST utilizando:

register_rest_route(...)
🔹 Banco de dados

Tabela criada automaticamente:

wp_usuarios_crud

Campos:

id
nome
email
senha
cpf
data_nascimento
imagem (LONGTEXT)
created_at
🔹 Upload de imagem
Imagem convertida para Base64 no frontend
Enviada via JSON para a API
Armazenada no banco como LONGTEXT

⚠️ Observação importante:

Não foi aplicada sanitização no campo imagem para evitar quebra do base64
🔹 Frontend (Nuxt + Pinia)
Gerenciamento de estado com Pinia
Consumo da API via fetch
Estrutura baseada em páginas:
/ → dashboard (listagem)
/cadastro → criar usuário
/editar/[id] → editar usuário
🔹 Máscara de CPF

Aplicada automaticamente no input:

000.000.000-00
🐳 Docker

Projeto preparado para rodar com:

docker compose up

Containers utilizados:

wordpress
mysql
🧪 Testes realizados
✔ CRUD completo funcionando
✔ Upload e exibição de imagem
✔ Persistência no banco
✔ Integração frontend/backend
✔ Rotas dinâmicas no Nuxt
✔ Responsividade (desktop/mobile)
📌 Observações
Não foi implementado autenticação (opcional no teste)
Foco em clareza, organização e funcionamento completo
Estrutura preparada para fácil evolução
👨‍💻 Autor

Raphael Casarini
https://github.com/Raphaeasar