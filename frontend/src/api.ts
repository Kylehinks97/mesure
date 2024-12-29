import axios from "axios";

const BASE_URL = import.meta.env.VITE_API_URL;

export const login = (email: string, password: string) => {
    return axios.post(`${BASE_URL}/login`, {
        email,
        password,
    })
}

export const getProjectsByUserId =  async (userId: number) => {
    return axios.get(`${BASE_URL}/project`, { params: { userId } })
}