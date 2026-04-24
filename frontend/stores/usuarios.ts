import { defineStore } from 'pinia'

export interface Usuario {
  id?: number
  nome: string
  email: string
  senha?: string
  confirmarSenha?: string
  cpf: string
  data_nascimento: string
  imagem?: string
}

const API_URL = 'http://localhost:8000/?rest_route=/custom/v1/usuarios'

async function api<T>(url: string, options?: RequestInit): Promise<T> {
  const response = await fetch(url, {
    headers: {
      'Content-Type': 'application/json',
      ...(options?.headers || {}),
    },
    ...options,
  })

  if (!response.ok) {
    throw new Error('Erro na API')
  }

  return response.json()
}

export const useUsuariosStore = defineStore('usuarios', {
  state: () => ({
    usuarios: [] as Usuario[],
    loading: false,
  }),

  actions: {
    async listar() {
      this.loading = true
      try {
        this.usuarios = await api<Usuario[]>(API_URL)
      } finally {
        this.loading = false
      }
    },

    async buscar(id: string | number) {
      return api<Usuario>(`${API_URL}/${id}`)
    },

    async criar(usuario: Usuario) {
      return api(API_URL, {
        method: 'POST',
        body: JSON.stringify(usuario),
      })
    },

    async atualizar(id: string | number, usuario: Usuario) {
      return api(`${API_URL}/${id}`, {
        method: 'PUT',
        body: JSON.stringify(usuario),
      })
    },

    async deletar(id: string | number) {
      await api(`${API_URL}/${id}`, {
        method: 'DELETE',
      })

      this.usuarios = this.usuarios.filter((u) => u.id !== Number(id))
    },
  },
})