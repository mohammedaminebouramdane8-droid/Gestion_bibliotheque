import { useEffect, useState } from "react";
import api from "./services/api";

function Livres() {
    const [livres, setLivres] = useState([]);
    const [erreur, setErreur] = useState("");

  useEffect(() => {
    api.get("livres.php")
        .then((response) => {
            console.log("TYPE:", typeof response.data);
            console.log("DATA:", response.data);
            console.log("JSON:", JSON.stringify(response.data));

            setLivres(
                Array.isArray(response.data) ? response.data : []
            );
        })
        .catch((error) => {
            console.error("API ERROR:", error);
        });
}, []);
       

    return (
        <div className="container mt-5">
            <h1>Gestion Bibliothèque</h1>
            <h3>Liste des livres</h3>

            {erreur && <p className="text-danger">{erreur}</p>}

            <table className="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Quantité</th>
                    </tr>
                </thead>

                <tbody>
                    {livres.map((livre) => (
                        <tr key={livre.id}>
                            <td>{livre.id}</td>
                            <td>{livre.titre}</td>
                            <td>{livre.auteur}</td>
                            <td>{livre.quantite}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

export default Livres;