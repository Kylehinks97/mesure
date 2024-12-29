import axios from "axios";

export const login = (email: string, password: string) => {
    return axios.post('/login', {
        email,
        password,
    })
}