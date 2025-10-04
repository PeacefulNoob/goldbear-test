
import store from '@/store';

export const isUserLoggedIn = () => {
  return !!store.getters['authData/isAuthenticated'];
};

export const getUserData = () => {
  return store.getters['authData/getUser'];
};