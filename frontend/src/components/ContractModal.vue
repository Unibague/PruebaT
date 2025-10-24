<script setup lang="ts">
import { reactive, watch, ref } from 'vue'
import { saveContract } from '../services/contracts'

const props = defineProps<{ modelValue: any | null }>()
const emit = defineEmits(['close','saved'])

const form = reactive({
  id: undefined as number | undefined,
  title: '',
  contractor_name: '',
  amount: 0,
  start_date: '',
  end_date: '',
  status: 'draft' as 'draft' | 'active' | 'terminated' | 'cancelled',
  description: ''
})

const errors = ref<Record<string,string[]>>({})
const loading = ref(false)
const serverError = ref('')

watch(() => props.modelValue, (contract) => {
  errors.value = {}
  serverError.value = ''
  Object.assign(form, contract ?? {
    id: undefined,
    title: '',
    contractor_name: '',
    amount: 0,
    start_date: '',
    end_date: '',
    status: 'draft' as 'draft' | 'active' | 'terminated' | 'cancelled',
    description: ''
  })
}, { immediate:true })

async function onSubmit() {
  loading.value = true
  errors.value = {}
  serverError.value = ''

  try {
    const payload = { ...form }
    if (!payload.id) delete payload.id

    await saveContract(payload)
    emit('saved')

  } catch (e:any) {
    if (e?.response?.status === 422) {
      errors.value = e.response.data.errors ?? {}
    } else {
      serverError.value = e?.response?.data?.message || e.message
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="overlay" @click.self="emit('close')">
    <div class="card">
      <h3>{{ form.id ? 'Editar contrato' : 'Nuevo contrato' }}</h3>

      <form @submit.prevent="onSubmit" class="grid">
        <input v-model="form.title" placeholder="Título" />
        <small class="err" v-if="errors.title">{{ errors.title[0] }}</small>

        <input v-model="form.contractor_name" placeholder="Contratista" />
        <small class="err" v-if="errors.contractor_name">{{ errors.contractor_name[0] }}</small>

        <input type="number" v-model.number="form.amount" placeholder="Monto" />
        <small class="err" v-if="errors.amount">{{ errors.amount[0] }}</small>

        <div class="dates">
          <label>Inicio <input type="date" v-model="form.start_date" /></label>
          <label>Fin <input type="date" v-model="form.end_date" /></label>
        </div>
        <small class="err" v-if="errors.start_date || errors.end_date">
          {{ errors.start_date?.[0] || errors.end_date?.[0] }}
        </small>

        <select v-model="form.status">
          <option value="draft">Borrador</option>
          <option value="active">Activo</option>
          <option value="terminated">Terminado</option>
          <option value="cancelled">Cancelado</option>
        </select>
        <small class="err" v-if="errors.status">{{ errors.status[0] }}</small>

        <textarea v-model="form.description" placeholder="Descripción"></textarea>

        <div class="actions">
          <button type="button" @click="emit('close')">Cancelar</button>
          <button class="primary" :disabled="loading">{{ loading ? 'Guardando…' : 'Guardar' }}</button>
        </div>

        <p class="err" v-if="serverError">⚠ {{ serverError }}</p>
      </form>
    </div>
  </div>
</template>

<style scoped>
.overlay{ position:fixed; inset:0; background:#0005; display:grid; place-items:center }
.card{ background:#fff; border-radius:12px; padding:1rem; width:100%; max-width:520px }
.grid{ display:grid; gap:.5rem }
.dates{ display:grid; grid-template-columns:1fr 1fr; gap:.5rem }
.actions{ display:flex; justify-content:flex-end; gap:.5rem }
.primary{ background:#0b6cff; color:#fff; border:none; padding:.5rem .75rem; border-radius:6px; cursor:pointer }
.err{ color:#b11; font-size:.8rem }
@media (max-width:640px){
  .dates{ grid-template-columns:1fr }
}
</style>
