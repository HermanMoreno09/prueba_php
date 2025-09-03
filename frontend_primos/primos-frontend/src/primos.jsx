import { useState } from "react";
import axios from "axios";
import "bootstrap/dist/css/bootstrap.min.css";

function Primos() {
  const [numero, setNumero] = useState("");
  const [resultado, setResultado] = useState(null);
  const [loading, setLoading] = useState(false);

  const consultarPrimo = async () => {
    if (!numero) {
      alert("Por favor ingrese un número");
      return;
    }

    setLoading(true);
    try {
      const response = await axios.get(
        `http://localhost/prueba_php/api_primos.php?number=${numero}`
      );
      setResultado(response.data);
    } catch (error) {
      console.error(error);
      alert("Error al consultar la api");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="container mt-5">
      <div className="card p-4 shadow-lg">
        <h2 className="text-center mb-4">Verificador de Numeros Primos en react </h2>

        <div className="mb-3">
          <label className="form-label">Ingrese un numero:</label>
          <input
            type="number"
            className="form-control"
            value={numero}
            onChange={(e) => setNumero(e.target.value)}
          />
        </div>

        <button
          className="btn btn-primary w-100"
          onClick={consultarPrimo}
          disabled={loading}
        >
          {loading ? "Consultando..." : "Consultar"}
        </button>

        {resultado && (
          <div className="alert alert-info mt-4 text-center">
            <p>
              <strong>Numero:</strong> {resultado.data.number}
            </p>
            <p>
              <strong>Es un numero primo?:</strong>{" "}
              {resultado.data.is_prime ? " Si es primo" : "No es primo "}
            </p>
          </div>
        )}
      </div>
    </div>
  );
}
export default Primos;
