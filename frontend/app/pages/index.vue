<script setup lang="ts">
import { onMounted } from 'vue'
import { useUsuariosStore } from '../../stores/usuarios'

const store = useUsuariosStore()

onMounted(() => {
  store.listar()
})

async function remover(id?: number) {
  if (!id) return
  if (!confirm('Deseja excluir este usuário?')) return

  await store.deletar(id)
}
</script>

<template>
  <main class="page">
    <section class="card">
      <div class="top">
        <div>
          <h1>Dashboard de Usuários</h1>
          <p>CRUD Nuxt + Pinia + WordPress REST API</p>
        </div>

        <NuxtLink to="/cadastro" class="btn primary">
          Novo usuário
        </NuxtLink>
      </div>

      <div v-if="store.loading" class="empty">
        Carregando...
      </div>

      <div v-else-if="!store.usuarios.length" class="empty">
        Nenhum usuário cadastrado.
      </div>

      <div v-else class="table-box">
        <table>
          <thead>
            <tr>
              <th>Imagem</th>
              <th>Nome</th>
              <th>Email</th>
              <th>CPF</th>
              <th>Nascimento</th>
              <th>Ações</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="usuario in store.usuarios" :key="usuario.id">
              <td>
                <!-- 👇 AQUI É A ALTERAÇÃO -->
                <img
                  v-if="usuario.imagem"
                  :src="usuario.imagem"
                  class="avatar"
                />
                <div v-else class="avatar fake">
                  {{ usuario.nome?.charAt(0).toUpperCase() }}
                </div>
              </td>

              <td>{{ usuario.nome }}</td>
              <td>{{ usuario.email }}</td>
              <td>{{ usuario.cpf }}</td>
              <td>{{ usuario.data_nascimento }}</td>

              <td class="actions">
                <NuxtLink :to="`/editar/${usuario.id}`" class="btn edit">
                  Editar
                </NuxtLink>

                <button class="btn danger" @click="remover(usuario.id)">
                  Excluir
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</template>

<style>
body {
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
  background: #f4f6f8;
  color: #111827;
}

.page {
  min-height: 100vh;
  padding: 40px 20px;
}

.card {
  max-width: 1100px;
  margin: auto;
  background: white;
  border-radius: 18px;
  padding: 28px;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
}

.top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
}

h1 {
  margin: 0;
}

p {
  color: #6b7280;
}

.btn {
  border: 0;
  border-radius: 8px;
  padding: 10px 14px;
  text-decoration: none;
  cursor: pointer;
  font-size: 14px;
  color: white;
}

.primary {
  background: #111827;
}

.edit {
  background: #2563eb;
}

.danger {
  background: #dc2626;
}

.table-box {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  padding: 14px;
  border-bottom: 1px solid #e5e7eb;
  text-align: left;
}

th {
  background: #f9fafb;
}

.actions {
  display: flex;
  gap: 8px;
}

.avatar {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  object-fit: cover;
  border: 1px solid #e5e7eb;
}

.fake {
  background: #e5e7eb;
  color: #16a34a;
  display: grid;
  place-items: center;
  font-weight: bold;
}

.empty {
  padding: 40px;
  text-align: center;
  color: #6b7280;
}

@media (max-width: 700px) {
  .top {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }

  .card {
    padding: 20px;
  }
}
</style>