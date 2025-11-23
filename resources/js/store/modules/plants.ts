import axios from 'axios'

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

interface PlantsState {
  plants: Plant[]
  plantTypes: PlantType[]
  protectionProducts: PlantProtectionProduct[]
  loading: boolean
  error: string | null
}

const state: PlantsState = {
  plants: [],
  plantTypes: [],
  protectionProducts: [],
  loading: false,
  error: null,
}

export const plantsModule = {
  namespaced: true,
  state,
  mutations: {
    SET_PLANTS(state: PlantsState, plants: Plant[]) {
      state.plants = plants
    },
    SET_PLANT_TYPES(state: PlantsState, types: PlantType[]) {
      state.plantTypes = types
    },
    SET_PROTECTION_PRODUCTS(state: PlantsState, products: PlantProtectionProduct[]) {
      state.protectionProducts = products
    },
    SET_LOADING(state: PlantsState, loading: boolean) {
      state.loading = loading
    },
    SET_ERROR(state: PlantsState, error: string | null) {
      state.error = error
    },
  },
  actions: {
    async fetchPlants({ commit }: any) {
      commit('SET_LOADING', true)
      commit('SET_ERROR', null)
      try {
        const response = await axios.get('/api/plants')
        commit('SET_PLANTS', response.data.data)
      } catch (err) {
        commit('SET_ERROR', 'Failed to fetch plants')
        console.error(err)
      } finally {
        commit('SET_LOADING', false)
      }
    },
    async fetchPlantTypes({ commit }: any) {
      try {
        const response = await axios.get('/api/plant-types')
        commit('SET_PLANT_TYPES', response.data.data)
      } catch (err) {
        console.error(err)
      }
    },
    async fetchProtectionProducts({ commit }: any) {
      try {
        const response = await axios.get('/api/plant-protection-products')
        commit('SET_PROTECTION_PRODUCTS', response.data.data)
      } catch (err) {
        console.error(err)
      }
    },
    async createPlant({ commit, dispatch }: any, data: {
      title: string
      age: number
      plant_type_id: number
      protection_products?: number[]
    }) {
      commit('SET_LOADING', true)
      commit('SET_ERROR', null)
      try {
        await axios.post('/api/plants', data)
        await dispatch('fetchPlants')
      } catch (err) {
        commit('SET_ERROR', 'Failed to create plant')
        throw err
      } finally {
        commit('SET_LOADING', false)
      }
    },
    async updatePlant({ commit, dispatch }: any, { id, data }: {
      id: number
      data: {
        title: string
        age: number
        plant_type_id: number
        protection_products?: number[]
      }
    }) {
      commit('SET_LOADING', true)
      commit('SET_ERROR', null)
      try {
        await axios.put(`/api/plants/${id}`, data)
        await dispatch('fetchPlants')
      } catch (err) {
        commit('SET_ERROR', 'Failed to update plant')
        throw err
      } finally {
        commit('SET_LOADING', false)
      }
    },
    async deletePlant({ commit, dispatch }: any, id: number) {
      commit('SET_LOADING', true)
      commit('SET_ERROR', null)
      try {
        await axios.delete(`/api/plants/${id}`)
        await dispatch('fetchPlants')
      } catch (err) {
        commit('SET_ERROR', 'Failed to delete plant')
        throw err
      } finally {
        commit('SET_LOADING', false)
      }
    },
    async createPlantType({ commit, dispatch }: any, title: string) {
      try {
        await axios.post('/api/plant-types', { title })
        await dispatch('fetchPlantTypes')
      } catch (err) {
        throw err
      }
    },
    async updatePlantType({ commit, dispatch }: any, { id, title }: { id: number, title: string }) {
      try {
        await axios.put(`/api/plant-types/${id}`, { title })
        await dispatch('fetchPlantTypes')
      } catch (err) {
        throw err
      }
    },
    async deletePlantType({ commit, dispatch }: any, id: number) {
      try {
        await axios.delete(`/api/plant-types/${id}`)
        await dispatch('fetchPlantTypes')
      } catch (err) {
        throw err
      }
    },
    async createProtectionProduct({ commit, dispatch }: any, { title, dose }: { title: string, dose?: number }) {
      try {
        await axios.post('/api/plant-protection-products', { title, dose })
        await dispatch('fetchProtectionProducts')
      } catch (err) {
        throw err
      }
    },
  },
  getters: {
    plants: (state: PlantsState) => state.plants,
    plantTypes: (state: PlantsState) => state.plantTypes,
    protectionProducts: (state: PlantsState) => state.protectionProducts,
    loading: (state: PlantsState) => state.loading,
    error: (state: PlantsState) => state.error,
    plantById: (state: PlantsState) => (id: number) => {
      return state.plants.find(plant => plant.id === id)
    },
  },
}

