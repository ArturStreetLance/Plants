<template>
  <AppLayout>
    <div class="container mx-auto p-6">
      <div class="mb-6 flex items-center justify-between">
        <Heading>Plant Types</Heading>
        <Button @click="openDialog">Add Type</Button>
      </div>

      <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <Card v-for="type in plantTypes" :key="type.id">
          <CardHeader>
            <div class="flex items-center justify-between">
              <CardTitle>{{ type.title }}</CardTitle>
              <div class="flex gap-2">
                <Button variant="outline" size="sm" @click="openEditDialog(type)">Edit</Button>
                <Button variant="destructive" size="sm" @click="handleDelete(type.id)">
                  Delete
                </Button>
              </div>
            </div>
          </CardHeader>
        </Card>
      </div>

      <Dialog v-model:open="dialogOpen">
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{{ isEditing ? 'Edit Plant Type' : 'Create Plant Type' }}</DialogTitle>
          </DialogHeader>
          <form @submit.prevent="handleSubmit" class="space-y-4">
            <div>
              <Label for="title">Title</Label>
              <Input id="title" v-model="title" required />
            </div>
            <DialogFooter>
              <Button type="button" variant="outline" @click="dialogOpen = false">
                Cancel
              </Button>
              <Button type="submit">{{ isEditing ? 'Update' : 'Create' }}</Button>
            </DialogFooter>
          </form>
        </DialogContent>
      </Dialog>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { Button } from '@/components/ui/button'
import { Card, CardHeader, CardTitle } from '@/components/ui/card'
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import Heading from '@/components/Heading.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import store from '@/store'
import type { PlantType } from '@/store/modules/plants'
import { computed, onMounted, ref } from 'vue'

const plantTypes = computed(() => store.getters['plants/plantTypes'])

const dialogOpen = ref(false)
const isEditing = ref(false)
const editingId = ref<number | null>(null)
const title = ref('')

const openDialog = () => {
  isEditing.value = false
  editingId.value = null
  title.value = ''
  dialogOpen.value = true
}

const openEditDialog = (type: PlantType) => {
  isEditing.value = true
  editingId.value = type.id
  title.value = type.title
  dialogOpen.value = true
}

const handleSubmit = async () => {
  try {
    if (isEditing.value && editingId.value) {
      await store.dispatch('plants/updatePlantType', { id: editingId.value, title: title.value })
    } else {
      await store.dispatch('plants/createPlantType', title.value)
    }
    dialogOpen.value = false
  } catch (err) {
    console.error(err)
  }
}

const handleDelete = async (id: number) => {
  if (confirm('Are you sure you want to delete this plant type?')) {
    await store.dispatch('plants/deletePlantType', id)
  }
}

onMounted(() => {
  store.dispatch('plants/fetchPlantTypes')
})
</script>

