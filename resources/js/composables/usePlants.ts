import { router } from '@inertiajs/vue3'
import axios from 'axios'
import { ref } from 'vue'

export interface PlantType {
  id: number
  title: string
}

export interface PlantProtectionProduct {
  id: number
  title: string
  dose: number | null
}

export interface Plant {
  id: number
  title: string
  age: number
  plant_type: PlantType
  protection_products: PlantProtectionProduct[]
}

export function usePlants() {
  const plants = ref<Plant[]>([])
  const plantTypes = ref<PlantType[]>([])
  const protectionProducts = ref<PlantProtectionProduct[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchPlants = async () => {
    loading.value = true
    error.value = null
    try {
      const response = await axios.get('/api/plants')
      plants.value = response.data.data
    } catch (err) {
      error.value = 'Failed to fetch plants'
      console.error(err)
    } finally {
      loading.value = false
    }
  }

  const fetchPlantTypes = async () => {
    try {
      const response = await axios.get('/api/plant-types')
      plantTypes.value = response.data.data
    } catch (err) {
      console.error(err)
    }
  }

  const fetchProtectionProducts = async () => {
    try {
      const response = await axios.get('/api/plant-protection-products')
      protectionProducts.value = response.data.data
    } catch (err) {
      console.error(err)
    }
  }

  const createPlant = async (data: {
    title: string
    age: number
    plant_type_id: number
    protection_products?: number[]
  }) => {
    loading.value = true
    error.value = null
    try {
      await axios.post('/api/plants', data)
      await fetchPlants()
    } catch (err) {
      error.value = 'Failed to create plant'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updatePlant = async (
    id: number,
    data: {
      title: string
      age: number
      plant_type_id: number
      protection_products?: number[]
    },
  ) => {
    loading.value = true
    error.value = null
    try {
      await axios.put(`/api/plants/${id}`, data)
      await fetchPlants()
    } catch (err) {
      error.value = 'Failed to update plant'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deletePlant = async (id: number) => {
    loading.value = true
    error.value = null
    try {
      await axios.delete(`/api/plants/${id}`)
      await fetchPlants()
    } catch (err) {
      error.value = 'Failed to delete plant'
      throw err
    } finally {
      loading.value = false
    }
  }

  const createPlantType = async (title: string) => {
    try {
      await axios.post('/api/plant-types', { title })
      await fetchPlantTypes()
    } catch (err) {
      throw err
    }
  }

  const createProtectionProduct = async (title: string, dose?: number) => {
    try {
      await axios.post('/api/plant-protection-products', { title, dose })
      await fetchProtectionProducts()
    } catch (err) {
      throw err
    }
  }

  return {
    plants,
    plantTypes,
    protectionProducts,
    loading,
    error,
    fetchPlants,
    fetchPlantTypes,
    fetchProtectionProducts,
    createPlant,
    updatePlant,
    deletePlant,
    createPlantType,
    createProtectionProduct,
  }
}

