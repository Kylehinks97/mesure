import type { Project } from "../types";

type ProjectsTableProps = {
    projects: Project[]
}

export default function ProjectsTable({ projects }: ProjectsTableProps) {
    return (
        <div>
            {projects.length === 0 && <div>No projects</div>}
            {projects.map(({ id, name }: Project) => (
                <div key={id}>{name}</div>
            ))}
        </div>
    );
}
