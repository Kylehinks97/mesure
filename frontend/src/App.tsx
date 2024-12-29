import { BrowserRouter, Routes, Route } from "react-router-dom";
import LoginPage from "./Login/LoginPage.tsx";
import ProjectPage from "./Project/ProjectPage.tsx";

export default function App() {
	return (
		<BrowserRouter>
			<Routes>
				<Route path="/login" element={<LoginPage />} />
				<Route path="/projects" element={<ProjectPage />} />
			</Routes>
		</BrowserRouter>
	);
}
