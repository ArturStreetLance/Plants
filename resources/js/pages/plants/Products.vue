<template>
  <AppLayout>
    <div class="container mx-auto p-6">
      <div class="mb-6 flex items-center justify-between">
        <Heading>Plant Protection Products</Heading>
        <Button @click="openDialog">Add Product</Button>
      </div>

      <div class="grid gap-4">
        <Card v-for="product in protectionProducts" :key="product.id">
          <CardHeader>
            <div class="flex items-center justify-between">
              <div>
                <CardTitle>{{ product.title }}</CardTitle>
                <CardDescription v-if="product.dose">Dose: {{ product.dose }}</CardDescription>
              </div>
            </div>
          </CardHeader>
        </Card>
      </div>

      <Dialog v-model:open="dialogOpen">
        <DialogContent>
          <DialogHeader>
            <DialogTitle>Create Protection Product</DialogTitle>
          </DialogHeader>
          <form @submit.prevent="handleSubmit" class="space-y-4">
            <div>
              <Label for="title">Title</Label>
              <Input id="title" v-model="form.title" required />
            </div>
            <div>
              <Label for="dose">Dose (optional)</Label>
              <Input id="dose" v-model.number="form.dose" type="number" step="0.01" />
            </div>
            <DialogFooter>
              <Button type="button" variant="outline" @click="dialogOpen = false">
                Cancel
              </Button>
              <Button type="submit">Create</Button>
            </DialogFooter>
          </form>
        </DialogContent>
      </Dialog>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { Button } from '@/components/ui/button'
import { Card, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import Heading from '@/components/Heading.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import store from '@/store'
import { computed, onMounted, ref } from 'vue'

const protectionProducts = computed(() => store.getters['plants/protectionProducts'])

const dialogOpen = ref(false)
const form = ref({
  title: '',
  dose: undefined as number | undefined,
})

const openDialog = () => {
  form.value = {
    title: '',
    dose: undefined,
  }
  dialogOpen.value = true
}

const handleSubmit = async () => {
  try {
    await store.dispatch('plants/createProtectionProduct', {
      title: form.value.title,
      dose: form.value.dose,
    })
    dialogOpen.value = false
  } catch (err) {
    console.error(err)
  }
}

onMounted(() => {
  store.dispatch('plants/fetchProtectionProducts')
})
</script>

