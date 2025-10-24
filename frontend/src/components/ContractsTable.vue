<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { listContracts, deleteContract, type ContractFilters } from '../services/contracts';
import ContractModal from '@/components/ContractModal.vue';

const rows = ref<any[]>([]);
const meta = ref({ current_page: 1, total: 0, per_page: 10 });

const loading = ref(false);
const error = ref<string|null>(null);
const page = ref(1);
const perPage = ref(10);

const filters = ref<ContractFilters>({ status: '', date_from: '', date_to: '', q: '' });

const showModal = ref(false);
const editing = ref<any|null>(null);

async function fetchData() {
  loading.value = true; 
  error.value = null;
  try {
    const res = await listContracts({ ...filters.value, page: page.value, per_page: perPage.value });
    rows.value = res.data;
    meta.value = {
      current_page: res.current_page,
      total: res.total,
      per_page: res.per_page,
    };
  } catch (e: any) {
    error.value = e?.response?.data?.message || e.message;
  } finally {
    loading.value = false;
  }
}

function onDelete(id:number){
  if(confirm('¿Eliminar contrato?')){
    deleteContract(id).then(fetchData);
  }
}
function openCreate(){ editing.value=null; showModal.value=true; }
function openEdit(row:any){ editing.value=row; showModal.value=true; }

onMounted(fetchData);
watch([page, filters], fetchData, { deep:true });
</script>

<template>
  <div style="max-width:900px;margin:auto;padding:1rem">
    <h2>Contratos</h2>

    <div class="filters">
      <input v-model="filters.q" placeholder="Buscar..." @input="fetchData"/>
      <select v-model="filters.status" @change="fetchData">
        <option value="">Todos</option>
        <option value="draft">Borrador</option>
        <option value="active">Activo</option>
        <option value="terminated">Terminado</option>
        <option value="cancelled">Cancelado</option>
      </select>
      <input type="date" v-model="filters.date_from" @change="fetchData"/>
      <input type="date" v-model="filters.date_to" @change="fetchData"/>
      <button class="btn" @click="openCreate">+ Nuevo</button>
    </div>

    <div v-if="loading">Cargando…</div>
    <div v-else-if="error" class="error">{{ error }}</div>

    <div v-else>
      <table>
        <thead>
          <tr><th>Título</th><th>Contratista</th><th>Monto</th><th>Estado</th><th>Inicio</th><th>Fin</th><th></th></tr>
        </thead>
        <tbody>
          <tr v-for="r in rows" :key="r.id">
            <td>{{ r.title }}</td>
            <td>{{ r.contractor_name }}</td>
            <td>{{ Number(r.amount).toLocaleString() }}</td>
            <td>{{ r.status }}</td>
            <td>{{ r.start_date }}</td>
            <td>{{ r.end_date ?? '—' }}</td>
            <td>
              <button @click="openEdit(r)">Editar</button>
              <button class="danger" @click="onDelete(r.id)">Eliminar</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="pagination" v-if="meta.total > perPage">
        <button :disabled="page<=1" @click="page--">Anterior</button>
        <span>Página {{ page }} / {{ Math.ceil(meta.total / perPage) }}</span>
        <button :disabled="page >= Math.ceil(meta.total / perPage)" @click="page++">Siguiente</button>
      </div>
    </div>

    <ContractModal v-if="showModal" :model-value="editing" @close="showModal=false" @saved="showModal=false; fetchData()" />
  </div>
</template>

<style scoped>
.filters { display:grid; gap:.5rem; grid-template-columns:1fr 140px 1fr 1fr 120px; margin-bottom:1rem }
table { width:100%; border-collapse:collapse }
th, td { border-bottom:1px solid #eee; padding:.5rem }
.error{ color:#c00 }
.btn{ background:#005eff; color:white; border:none; padding:.5rem; border-radius:6px }
@media (max-width:640px){
  .filters{ grid-template-columns:1fr }
}
</style>
