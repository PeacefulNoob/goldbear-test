const authData = {
    namespaced: true,
    state: () => ({
        token: localStorage.getItem("login-token"),
        user: JSON.parse(localStorage.getItem("user")),
    }),
    mutations: {
        setUser(state, user) {
            state.user = user;
            localStorage.setItem("user", JSON.stringify(user));
        },
        setToken(state, token) {
            state.token = token;
            localStorage.setItem("login-token", token);
        },
        clearAuthData(state) {
            state.user = null;
            state.token = null;
            localStorage.removeItem("login-token");
            localStorage.removeItem("user");
        },
    },
    actions: {
        login({ commit }, { user, token }) {
            commit('setUser', user);
            commit('setToken', token);
        },
        logout({ commit }) {
            commit('clearAuthData');
        },
    },
    getters: {
        isAuthenticated(state) {
            return !!state.token;
        },
        getUser(state) {
            return state.user;
        },
    },
};

export default authData;