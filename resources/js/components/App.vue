<template>
  <div class="min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-6xl mx-auto">
      <!-- Header -->
      <header class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-8 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
          <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Sistema de Control de Ventas</h1>
          <p class="mt-1 text-slate-500 font-medium">Gestión de Inventario y Transacciones en tiempo real</p>
        </div>
        <div class="flex items-center gap-2 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-full border border-emerald-100 text-sm font-semibold">
          <span class="relative flex h-2 w-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
          </span>
          API Backend Activo
        </div>
      </header>

      <!-- Main Content Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Products Table Section (2/3 width on desktop) -->
        <div class="lg:col-span-2 flex flex-col gap-6">
          <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
              <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z" />
                </svg>
                Catálogo de Productos
              </h2>
              <button @click="obtenerProductos" class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Actualizar lista">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" :class="{'animate-spin': cargandoProductos}">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H18" />
                </svg>
              </button>
            </div>
            
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-slate-50 text-slate-400 uppercase text-xs font-bold tracking-wider border-b border-slate-100">
                    <th class="py-4 px-6">ID</th>
                    <th class="py-4 px-6">Nombre</th>
                    <th class="py-4 px-6">Descripción</th>
                    <th class="py-4 px-6 text-right">Precio</th>
                    <th class="py-4 px-6 text-center">Stock</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <tr v-if="cargandoProductos" class="text-center">
                    <td colspan="5" class="py-8 text-slate-400 font-medium">Cargando productos...</td>
                  </tr>
                  <tr v-else-if="productos.length === 0" class="text-center">
                    <td colspan="5" class="py-8 text-slate-400 font-medium">No hay productos disponibles.</td>
                  </tr>
                  <tr v-for="producto in productos" :key="producto.id" class="hover:bg-slate-50/50 transition-colors group">
                    <td class="py-4 px-6 text-slate-400 font-semibold text-sm">#{{ producto.id }}</td>
                    <td class="py-4 px-6 font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ producto.nombre }}</td>
                    <td class="py-4 px-6 text-slate-500 text-sm max-w-xs truncate" :title="producto.descripcion">{{ producto.descripcion }}</td>
                    <td class="py-4 px-6 text-right font-semibold text-slate-900">${{ parseFloat(producto.precio).toFixed(2) }}</td>
                    <td class="py-4 px-6 text-center">
                      <span :class="obtenerClaseBadgeStock(producto.stock)" class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold leading-5">
                        {{ producto.stock }} u.
                        <span class="ml-1.5 font-normal">({{ obtenerTextoEstadoStock(producto.stock) }})</span>
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Sales Form Section (1/3 width on desktop) -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden sticky top-6">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
              <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                  <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
                </svg>
                Registrar Venta
              </h2>
            </div>
            
            <form @submit.prevent="registrarVenta" class="p-6 flex flex-col gap-5">
              <!-- Success/Error Alerts -->
              <transition name="fade">
                <div v-if="mensajeExito" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-2.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  <span>{{ mensajeExito }}</span>
                </div>
              </transition>
              
              <transition name="fade">
                <div v-if="mensajeError" class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-start gap-2.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-500 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                  </svg>
                  <div class="flex-1">
                    <span class="font-bold">Error:</span> {{ mensajeError }}
                  </div>
                </div>
              </transition>

              <!-- Product Select -->
              <div>
                <label for="producto_id" class="block text-sm font-bold text-slate-700 mb-1.5">Seleccionar Producto</label>
                <select 
                  id="producto_id" 
                  v-model="selectedProductoId" 
                  @change="manejarCambioProducto"
                  class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all cursor-pointer"
                  required
                >
                  <option value="" disabled selected>-- Elija un producto --</option>
                  <option 
                    v-for="producto in productos" 
                    :key="producto.id" 
                    :value="producto.id"
                    :disabled="producto.stock === 0"
                  >
                    {{ producto.nombre }} (${{ parseFloat(producto.precio).toFixed(2) }}) - Stock: {{ producto.stock }} u. {{ producto.stock === 0 ? '[AGOTADO]' : '' }}
                  </option>
                </select>
                <p v-if="erroresValidacion.producto_id" class="mt-1 text-xs text-rose-600 font-medium">{{ erroresValidacion.producto_id[0] }}</p>
              </div>

              <!-- Quantity Input -->
              <div>
                <label for="cantidad" class="block text-sm font-bold text-slate-700 mb-1.5">Cantidad</label>
                <div class="flex items-center gap-2">
                  <button 
                    type="button" 
                    @click="ajustarCantidad(-1)" 
                    :disabled="cantidad <= 1 || !selectedProductoId"
                    class="p-2.5 bg-slate-100 hover:bg-slate-200 disabled:opacity-40 disabled:hover:bg-slate-100 text-slate-600 rounded-xl transition-all"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4" />
                    </svg>
                  </button>
                  <input 
                    id="cantidad" 
                    type="number" 
                    v-model.number="cantidad" 
                    min="1" 
                    :max="productoSeleccionado ? productoSeleccionado.stock : 9999"
                    :disabled="!selectedProductoId"
                    class="flex-1 text-center bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                    required
                  />
                  <button 
                    type="button" 
                    @click="ajustarCantidad(1)" 
                    :disabled="!selectedProductoId || (productoSeleccionado && cantidad >= productoSeleccionado.stock)"
                    class="p-2.5 bg-slate-100 hover:bg-slate-200 disabled:opacity-40 disabled:hover:bg-slate-100 text-slate-600 rounded-xl transition-all"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                  </button>
                </div>
                <p v-if="erroresValidacion.cantidad" class="mt-1 text-xs text-rose-600 font-medium">{{ erroresValidacion.cantidad[0] }}</p>
                <p v-if="productoSeleccionado" class="mt-1.5 text-xs text-slate-500 flex justify-between px-1">
                  <span>Stock disponible: <strong>{{ productoSeleccionado.stock }} u.</strong></span>
                  <span v-if="cantidad > productoSeleccionado.stock" class="text-rose-600 font-bold">¡Supera el stock disponible!</span>
                </p>
              </div>

              <!-- Real-time Cost Calculation -->
              <div v-if="productoSeleccionado" class="bg-indigo-50/50 rounded-xl border border-indigo-100/50 p-4 flex flex-col gap-2">
                <div class="flex justify-between text-xs text-indigo-700 font-medium">
                  <span>Precio Unitario:</span>
                  <span>${{ parseFloat(productoSeleccionado.precio).toFixed(2) }}</span>
                </div>
                <div class="flex justify-between text-xs text-indigo-700 font-medium">
                  <span>Cantidad:</span>
                  <span>x {{ cantidad }}</span>
                </div>
                <div class="h-px bg-indigo-100 my-1"></div>
                <div class="flex justify-between text-sm font-bold text-indigo-900">
                  <span>Total a Pagar:</span>
                  <span class="text-base text-indigo-600">${{ totalCalculado }}</span>
                </div>
              </div>

              <!-- Submit Button -->
              <button 
                type="submit" 
                :disabled="registrando || !selectedProductoId || (productoSeleccionado && (cantidad > productoSeleccionado.stock || cantidad < 1))"
                class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 disabled:opacity-50 text-white font-bold py-3.5 px-6 rounded-xl transition-all shadow-sm shadow-indigo-200 cursor-pointer flex items-center justify-center gap-2"
              >
                <svg v-if="registrando" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ registrando ? 'Registrando...' : 'Registrar Venta' }}
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Sales History (Full width) -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
          <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
            </svg>
            Historial de Ventas Registradas
          </h2>
          <button @click="obtenerVentas" class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Actualizar historial">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" :class="{'animate-spin': cargandoVentas}">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H18" />
            </svg>
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 text-slate-400 uppercase text-xs font-bold tracking-wider border-b border-slate-100">
                <th class="py-4 px-6">ID Venta</th>
                <th class="py-4 px-6">Producto</th>
                <th class="py-4 px-6 text-center">Cantidad Vendida</th>
                <th class="py-4 px-6 text-right">Monto Total</th>
                <th class="py-4 px-6 text-right">Fecha y Hora</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-if="cargandoVentas" class="text-center">
                <td colspan="5" class="py-8 text-slate-400 font-medium">Cargando ventas...</td>
              </tr>
              <tr v-else-if="ventas.length === 0" class="text-center">
                <td colspan="5" class="py-8 text-slate-400 font-medium">Aún no se han registrado ventas.</td>
              </tr>
              <tr v-for="venta in ventas" :key="venta.id" class="hover:bg-slate-50/50 transition-colors">
                <td class="py-4 px-6 text-slate-400 font-semibold text-sm">#{{ venta.id }}</td>
                <td class="py-4 px-6">
                  <div class="font-bold text-slate-800">{{ venta.producto ? venta.producto.nombre : 'Producto Eliminado' }}</div>
                  <div class="text-xs text-slate-400" v-if="venta.producto">Código: Prod-{{ venta.producto.id }}</div>
                </td>
                <td class="py-4 px-6 text-center font-semibold text-slate-700">{{ venta.cantidad }} u.</td>
                <td class="py-4 px-6 text-right font-bold text-emerald-600">${{ parseFloat(venta.total).toFixed(2) }}</td>
                <td class="py-4 px-6 text-right text-slate-500 text-sm font-medium">{{ formatearFecha(venta.created_at) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

// Variables de Estado (State)
const productos = ref([]);
const ventas = ref([]);
const selectedProductoId = ref('');
const cantidad = ref(1);

const cargandoProductos = ref(false);
const cargandoVentas = ref(false);
const registrando = ref(false);

const mensajeExito = ref('');
const mensajeError = ref('');
const erroresValidacion = ref({});

// Producto seleccionado computado
const productoSeleccionado = computed(() => {
  return productos.value.find(p => p.id === Number(selectedProductoId.value)) || null;
});

// Cálculo del total en tiempo real
const totalCalculado = computed(() => {
  if (!productoSeleccionado.value) return '0.00';
  return (parseFloat(productoSeleccionado.value.precio) * cantidad.value).toFixed(2);
});

// Obtener productos desde la API
const obtenerProductos = async () => {
  cargandoProductos.value = true;
  try {
    const response = await axios.get('/api/productos');
    productos.value = response.data;
  } catch (error) {
    console.error("Error al obtener productos:", error);
  } finally {
    cargandoProductos.value = false;
  }
};

// Obtener ventas desde la API
const obtenerVentas = async () => {
  cargandoVentas.value = true;
  try {
    const response = await axios.get('/api/ventas');
    ventas.value = response.data;
  } catch (error) {
    console.error("Error al obtener ventas:", error);
  } finally {
    cargandoVentas.value = false;
  }
};

// Manejar cambio en el dropdown de productos
const manejarCambioProducto = () => {
  cantidad.value = 1;
  mensajeError.value = '';
  mensajeExito.value = '';
  erroresValidacion.value = {};
};

// Ajustar cantidad con botones (+ / -)
const ajustarCantidad = (monto) => {
  const nuevaCant = cantidad.value + monto;
  if (nuevaCant < 1) return;
  if (productoSeleccionado.value && nuevaCant > productoSeleccionado.value.stock) return;
  cantidad.value = nuevaCant;
};

// Registrar venta
const registrarVenta = async () => {
  mensajeExito.value = '';
  mensajeError.value = '';
  erroresValidacion.value = {};

  if (!selectedProductoId.value) {
    mensajeError.value = "Por favor, seleccione un producto.";
    return;
  }

  if (cantidad.value < 1) {
    mensajeError.value = "La cantidad debe ser mayor o igual a 1.";
    return;
  }

  if (productoSeleccionado.value && cantidad.value > productoSeleccionado.value.stock) {
    mensajeError.value = `No hay suficiente stock. Stock disponible: ${productoSeleccionado.value.stock}`;
    return;
  }

  registrando.value = true;

  try {
    const response = await axios.post('/api/ventas', {
      producto_id: selectedProductoId.value,
      cantidad: cantidad.value
    });

    if (response.data.success) {
      mensajeExito.value = response.data.message;
      // Reiniciar formulario
      selectedProductoId.value = '';
      cantidad.value = 1;
      
      // Recargar datos actualizados
      await Promise.all([obtenerProductos(), obtenerVentas()]);
    }
  } catch (error) {
    if (error.response && error.response.status === 422) {
      erroresValidacion.value = error.response.data.errors || {};
      mensajeError.value = "Verifique los datos ingresados.";
    } else if (error.response && error.response.data && error.response.data.message) {
      mensajeError.value = error.response.data.message;
    } else {
      mensajeError.value = "Ocurrió un error al registrar la venta.";
    }
    console.error("Error al registrar venta:", error);
  } finally {
    registrando.value = false;
  }
};

// Obtener el texto del estado de stock
const obtenerTextoEstadoStock = (stock) => {
  if (stock === 0) return 'Agotado';
  if (stock <= 20) return 'Bajo stock';
  return 'En stock';
};

// Obtener la clase CSS según el stock
const obtenerClaseBadgeStock = (stock) => {
  if (stock === 0) {
    return 'bg-rose-50 text-rose-700 border border-rose-100';
  }
  if (stock <= 20) {
    return 'bg-amber-50 text-amber-700 border border-amber-100';
  }
  return 'bg-emerald-50 text-emerald-700 border border-emerald-100';
};

// Formateador de fecha
const formatearFecha = (dateString) => {
  if (!dateString) return '';
  const date = new Date(dateString);
  return date.toLocaleString('es-ES', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit'
  });
};

onMounted(() => {
  obtenerProductos();
  obtenerVentas();
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}
</style>
