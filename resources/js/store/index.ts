import { createStore } from 'vuex'
import { plantsModule } from './modules/plants'

export default createStore({
  modules: {
    plants: plantsModule,
  },
})

