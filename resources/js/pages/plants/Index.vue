<template>
  <AppLayout>
    <div class="container mx-auto p-6">
      <div class="mb-6 flex items-center justify-between">
        <Heading>Plants Management</Heading>
        <Button @click="openCreateDialog">Add Plant</Button>
      </div>

      <div v-if="loading" class="flex justify-center p-8">
        <Spinner />
      </div>

      <div v-else-if="error" class="p-4">
        <Alert variant="destructive">
          <AlertTitle>Error</AlertTitle>
          <AlertDescription>{{ error }}</AlertDescription>
        </Alert>
      </div>

      <div v-else-if="plants.length === 0" class="flex flex-col items-center justify-center p-12">
        <p class="text-muted-foreground">No plants found. Create your first plant to get started.</p>
      </div>

      <div v-else class="grid gap-4">
        <Card v-for="plant in plants" :key="plant.id">
          <CardHeader>
            <div class="flex items-center justify-between">
              <div>
                <CardTitle>{{ plant.title }}</CardTitle>
                <CardDescription>Age: {{ plant.age }} years</CardDescription>
              </div>
              <div class="flex gap-2">
                <Button variant="outline" size="sm" @click="openEditDialog(plant)">Edit</Button>
                <Button variant="destructive" size="sm" @click="handleDelete(plant.id)">
                  Delete
                </Button>
              </div>
            </div>
          </CardHeader>
          <CardContent>
            <div class="space-y-2">
              <div>
                <span class="font-semibold">Type:</span>
                <Badge class="ml-2">{{ plant.plant_type.title }}</Badge>
              </div>
              <div v-if="plant.protection_products.length">
                <span class="font-semibold">Protection Products:</span>
                <div class="mt-2 flex flex-wrap gap-2">
                  <Badge
                    v-for="product in plant.protection_products"
                    :key="product.id"
                    variant="secondary"
                  >
                    {{ product.title }}
                    <span v-if="product.dose" class="ml-1">({{ product.dose }})</span>
                  </Badge>
                </div>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      <Dialog v-model:open="dialogOpen">
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{{ isEditing ? 'Edit Plant' : 'Create Plant' }}</DialogTitle>
          </DialogHeader>
          <form @submit.prevent="handleSubmit" class="space-y-4">
            <div v-if="formErrors.general" class="mb-4">
              <Alert variant="destructive">
                <AlertDescription>{{ formErrors.general }}</AlertDescription>
              </Alert>
            </div>
            <div>
              <Label for="title">Title</Label>
              <Input id="title" v-model="form.title" :class="{ 'border-red-500': formErrors.title }" required />
              <InputError :message="formErrors.title" />
            </div>
            <div>
              <Label for="age">Age</Label>
              <Input id="age" v-model.number="form.age" type="number" min="0" :class="{ 'border-red-500': formErrors.age }" required />
              <InputError :message="formErrors.age" />
            </div>
            <div>
              <Label for="plant_type">Plant Type</Label>
              <select
                id="plant_type"
                v-model.number="form.plant_type_id"
                :class="['flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-hidden focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 md:text-sm', { 'border-red-500': formErrors.plant_type_id }]"
                required
              >
                <option :value="0">Select Type</option>
                <option v-for="type in plantTypes" :key="type.id" :value="type.id">
                  {{ type.title }}
                </option>
              </select>
              <InputError :message="formErrors.plant_type_id" />
              <p v-if="!formErrors.plant_type_id && plantTypes.length === 0" class="mt-1 text-sm text-muted-foreground">
                No plant types available. Please create one first.
              </p>
            </div>
            <div>
              <Label>Protection Products</Label>
              <div class="mt-2 space-y-2">
                <div
                  v-for="product in protectionProducts"
                  :key="product.id"
                  class="flex items-center space-x-2"
                >
                  <Checkbox
                    :id="`product-${product.id}`"
                    :checked="form.protection_products.includes(product.id)"
                    @update:checked="toggleProduct(product.id)"
                  />
                  <Label :for="`product-${product.id}`">{{ product.title }}</Label>
                </div>
              </div>
            </div>
            <DialogFooter>
              <Button type="button" variant="outline" @click="dialogOpen = false">
                Cancel
              </Button>
              <Button type="submit" :disabled="loading">
                {{ isEditing ? 'Update' : 'Create' }}
              </Button>
            </DialogFooter>
          </form>
        </DialogContent>
      </Dialog>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Checkbox } from '@/components/ui/checkbox'
import {
  Dialog,
  DialogContent,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Spinner } from '@/components/ui/spinner'
import InputError from '@/components/InputError.vue'
import Heading from '@/components/Heading.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import store from '@/store'
import type { Plant } from '@/store/modules/plants'
import { computed, onMounted, ref } from 'vue'

const plants = computed(() => store.getters['plants/plants'])
const plantTypes = computed(() => store.getters['plants/plantTypes'])
const protectionProducts = computed(() => store.getters['plants/protectionProducts'])
const loading = computed(() => store.getters['plants/loading'])
const error = computed(() => store.getters['plants/error'])

const dialogOpen = ref(false)
const isEditing = ref(false)
const editingId = ref<number | null>(null)

const form = ref({
  title: '',
  age: 0,
  plant_type_id: 0,
  protection_products: [] as number[],
})

const openCreateDialog = async () => {
  isEditing.value = false
  editingId.value = null
  form.value = {
    title: '',
    age: 0,
    plant_type_id: 0,
    protection_products: [],
  }
  formErrors.value = {}
  if (store.getters['plants/plantTypes'].length === 0) {
    await store.dispatch('plants/fetchPlantTypes')
  }
  if (store.getters['plants/protectionProducts'].length === 0) {
    await store.dispatch('plants/fetchProtectionProducts')
  }
  dialogOpen.value = true
}

const openEditDialog = (plant: Plant) => {
  isEditing.value = true
  editingId.value = plant.id
  form.value = {
    title: plant.title,
    age: plant.age,
    plant_type_id: plant.plant_type.id,
    protection_products: plant.protection_products.map((p) => p.id),
  }
  formErrors.value = {}
  dialogOpen.value = true
}

const toggleProduct = (productId: number) => {
  const index = form.value.protection_products.indexOf(productId)
  if (index > -1) {
    form.value.protection_products.splice(index, 1)
  } else {
    form.value.protection_products.push(productId)
  }
}

const formErrors = ref<Record<string, string>>({})

const handleSubmit = async () => {
  formErrors.value = {}

  if (form.value.plant_type_id === 0) {
    formErrors.value.plant_type_id = 'Please select a plant type'
    return
  }

  if (!form.value.title.trim()) {
    formErrors.value.title = 'Title is required'
    return
  }

  if (form.value.age < 0) {
    formErrors.value.age = 'Age must be a positive number'
    return
  }

  try {
    const data = {
      title: form.value.title.trim(),
      age: form.value.age,
      plant_type_id: form.value.plant_type_id,
      protection_products: form.value.protection_products,
    }

    if (isEditing.value && editingId.value) {
      await store.dispatch('plants/updatePlant', { id: editingId.value, data })
    } else {
      await store.dispatch('plants/createPlant', data)
    }
    dialogOpen.value = false
    formErrors.value = {}
  } catch (err: any) {
    if (err.response?.data?.errors) {
      formErrors.value = err.response.data.errors
    } else {
      formErrors.value.general = err.response?.data?.message || 'An error occurred'
    }
  }
}

const handleDelete = async (id: number) => {
  if (window.confirm('Are you sure you want to delete this plant? This action cannot be undone.')) {
    try {
      await store.dispatch('plants/deletePlant', id)
    } catch (err: any) {
      const errorMessage = err.response?.data?.message || 'Failed to delete plant'
      alert(errorMessage)
    }
  }
}

onMounted(() => {
  store.dispatch('plants/fetchPlants')
  store.dispatch('plants/fetchPlantTypes')
  store.dispatch('plants/fetchProtectionProducts')
})
</script>

