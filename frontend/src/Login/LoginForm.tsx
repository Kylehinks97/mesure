import {type ChangeEvent, useState} from "react";
import {login} from "../api.tsx";

export default function LoginForm() {
	const [email, setEmail] = useState<string>("");
	const [password, setPassword] = useState<string>("");

	const handleEmailChange = (e: ChangeEvent<HTMLInputElement>) => {
		setEmail(e.target.value);
	};

	const handlePasswordChange = (e: ChangeEvent<HTMLInputElement>) => {
		setPassword(e.target.value);
	};

    const handleSubmit = (e: ChangeEvent<HTMLFormElement>) => {
        e.preventDefault();

        login(email, password);
    }

	return (
		<div>
			<form onSubmit={handleSubmit}>
				<label htmlFor="email">Email</label>{" "}
				<input
					type="email"
					id="email"
					value={email}
					onChange={handleEmailChange}
				/>
				<label htmlFor="password">Password</label>{" "}
				<input
					type="password"
					id="password"
					value={password}
					onChange={handlePasswordChange}
				/>
				<button type="submit">Login</button>
			</form>
		</div>
	);
}
