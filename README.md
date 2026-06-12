# 🚀 CRUD de Usuários - Nuxt + WordPress REST API (Docker)

Projeto desenvolvido como teste técnico utilizando:

- Frontend: Nuxt 4 + Vue 3 + Pinia  
- Backend: WordPress (REST API customizada)  
- Banco: MySQL  
- Docker: Execução completa via docker-compose  

---

## 📌 Funcionalidades

- ✅ Cadastro de usuários  
- ✅ Listagem de usuários  
- ✅ Edição de usuários  
- ✅ Exclusão de usuários  
- ✅ Upload de imagem (base64)  
- ✅ Máscara de CPF  
- ✅ Interface responsiva  
- ✅ Integração completa com API WordPress  

---

## 🧱 Estrutura do Projeto


/backend → Plugin WordPress (API)
/frontend → Aplicação Nuxt
/docker-compose.yml → Orquestração completa


---

## ⚙️ Como executar o projeto (IMPORTANTE)

👉 O projeto roda **100% via Docker**

### 🔥 Subir tudo com 1 comando

```bash
docker compose up --build
🌐 Acessos
💻 Frontend
http://localhost:3000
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
🧠 Decisões Técnicas
🔹 Backend (WordPress)
Plugin customizado:
wp-content/plugins/usuarios-api.php
Endpoints criados manualmente com:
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
Convertida para base64 no frontend
Enviada via JSON
Armazenada no banco como LONGTEXT

⚠️ Observação:

Não foi aplicada sanitização no campo imagem para não corromper o base64
🔹 Frontend (Nuxt + Pinia)

Rotas:

/ → Dashboard (listagem)
/cadastro → Criar usuário
/editar/[id] → Editar usuário
🔹 Máscara de CPF

Formato aplicado automaticamente:

000.000.000-00
🐳 Docker

Serviços utilizados:


WordPress
MySQL
Frontend (Node + Nuxt)

👉 Todo o ambiente sobe com:

docker compose up
🧪 Testes realizados
✔ CRUD completo funcionando
✔ Upload e exibição de imagem
✔ Persistência no banco
✔ Comunicação frontend/backend
✔ Rotas dinâmicas no Nuxt
✔ Execução via Docker
📌 Observações
Não foi implementado autenticação (opcional no teste)
Projeto focado em clareza, organização e funcionamento completo
Estrutura preparada para evolução futura
👨‍💻 Autor

Raphael Casarini
https://github.com/Raphaesar92