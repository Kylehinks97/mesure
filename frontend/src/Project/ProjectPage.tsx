import { useEffect, useState } from 'react';
import ProjectsTable from './ProjectsTable';
import type { Project } from '../types';
import { getProjectsByUserId } from "../api.ts";

export default function ProjectPage() {
    const [projects, setProjects] = useState<Project[]>([]);
    const [loading, setLoading] = useState<boolean>(true);

    useEffect(() => {
        async function fetchProjects() {
            try {
                const { data: projects } = await getProjectsByUserId(21);

                setProjects(projects);

                setLoading(false);
            } catch (error) {
                console.error('Error fetching projects:', error);
                setLoading(false);
            }
        }

        fetchProjects();
    }, []);

    if (loading) {
        return <div>Loading...</div>;
    }

    return <ProjectsTable projects={projects} />;
}
