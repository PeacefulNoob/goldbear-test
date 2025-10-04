import { createStore } from 'vuex'
import authData from './auth-data'

export default createStore({
  modules: {
    authData,
  },
  strict: process.env.NODE_ENV === 'development',
})