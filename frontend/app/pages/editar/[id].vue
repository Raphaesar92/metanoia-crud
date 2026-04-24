<script setup lang="ts">
import { reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useUsuariosStore } from '../../../stores/usuarios'

const route = useRoute()
const router = useRouter()
const store = useUsuariosStore()

const form = reactive({
  nome: '',
  email: '',
  senha: '',
  confirmarSenha: '',
  cpf: '',
  data_nascimento: '',
  imagem: '',
})

function formatarCpf(valor: string) {
  return valor
    .replace(/\D/g, '')
    .slice(0, 11)
    .replace(/(\d{3})(\d)/, '$1.$2')
    .replace(/(\d{3})(\d)/, '$1.$2')
    .replace(/(\d{3})(\d{1,2})$/, '$1-$2')
}

function aplicarMascaraCpf(event: Event) {
  const input = event.target as HTMLInputElement
  form.cpf = formatarCpf(input.value)
}

function selecionarImagem(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]

  if (!file) return

  const tiposPermitidos = ['image/png', 'image/jpeg']

  if (!tiposPermitidos.includes(file.type)) {
    alert('Selecione uma imagem PNG ou JPG.')
    input.value = ''
    return
  }

  const reader = new FileReader()

  reader.onload = () => {
    form.imagem = String(reader.result)
  }

  reader.readAsDataURL(file)
}

function removerImagem() {
  form.imagem = ''
}

onMounted(async () => {
  const usuario = await store.buscar(route.params.id as string)

  form.nome = usuario.nome
  form.email = usuario.email
  form.cpf = formatarCpf(usuario.cpf)
  form.data_nascimento = usuario.data_nascimento
  form.imagem = usuario.imagem || ''
})

async function salvar() {
  if (form.senha && form.senha !== form.confirmarSenha) {
    alert('As senhas não conferem.')
    return
  }

  await store.atualizar(route.params.id as string, form)
  router.push('/')
}
</script>

<template>
  <main class="page">
    <section class="form-card">
      <NuxtLink to="/" class="back">← Voltar</NuxtLink>

      <h1>ALTERAR USUÁRIO</h1>

      <form class="form" @submit.prevent="salvar">
        <div class="fields">
          <label>
            Nome
            <input v-model="form.nome" required />
          </label>

          <label>
            Email
            <input v-model="form.email" type="email" required />
          </label>

          <label>
            Nova senha
            <input v-model="form.senha" type="password" />
          </label>

          <label>
            Confirmar senha
            <input v-model="form.confirmarSenha" type="password" />
          </label>

          <label>
            CPF
            <input
              v-model="form.cpf"
              required
              maxlength="14"
              placeholder="000.000.000-00"
              @input="aplicarMascaraCpf"
            />
          </label>

          <label>
            Data de Nasc.
            <input v-model="form.data_nascimento" type="date" required />
          </label>
        </div>

        <div class="image-area">
          <img v-if="form.imagem" :src="form.imagem" class="preview" />
          <div v-else class="image-placeholder">+</div>

          <label>
            Imagem do usuário
            <input
              type="file"
              accept="image/png,image/jpeg"
              @change="selecionarImagem"
            />
          </label>

          <button
            v-if="form.imagem"
            type="button"
            class="remove-image"
            @click="removerImagem"
          >
            Remover imagem
          </button>

          <small>Escolha uma imagem PNG ou JPG</small>
        </div>

        <button class="submit" type="submit">
          SALVAR
        </button>
      </form>
    </section>
  </main>
</template>

<style scoped>
.page {
  min-height: 100vh;
  padding: 40px 20px;
  background: #f4f6f8;
  font-family: Arial, Helvetica, sans-serif;
}

.form-card {
  max-width: 900px;
  margin: auto;
  background: white;
  border-radius: 18px;
  padding: 32px;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
}

.back {
  color: #111827;
  text-decoration: none;
}

h1 {
  text-align: center;
  margin: 20px 0 32px;
}

.form {
  display: grid;
  grid-template-columns: 1fr 220px;
  gap: 32px;
}

.fields {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 18px 24px;
}

label {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

input {
  height: 36px;
  border: 1px solid #9ca3af;
  border-radius: 6px;
  padding: 8px;
}

input[type='file'] {
  height: auto;
}

.image-area {
  display: flex;
  flex-direction: column;
  gap: 12px;
  text-align: center;
}

.preview,
.image-placeholder {
  width: 160px;
  height: 160px;
  margin: auto;
  border: 1px solid #111827;
}

.preview {
  object-fit: cover;
}

.image-placeholder {
  display: grid;
  place-items: center;
  color: #16a34a;
  font-size: 36px;
  font-weight: bold;
  background:
    linear-gradient(to top right, transparent 49%, #111827 50%, transparent 51%),
    linear-gradient(to bottom right, transparent 49%, #111827 50%, transparent 51%),
    #f3f4f6;
}

.remove-image {
  background: #dc2626;
  color: white;
  border: 0;
  border-radius: 6px;
  padding: 8px 12px;
  cursor: pointer;
}

.submit {
  grid-column: 1 / -1;
  justify-self: center;
  background: #111827;
  color: white;
  border: 0;
  border-radius: 8px;
  padding: 12px 28px;
  cursor: pointer;
}

@media (max-width: 768px) {
  .form {
    grid-template-columns: 1fr;
  }

  .fields {
    grid-template-columns: 1fr;
  }
}
</style>