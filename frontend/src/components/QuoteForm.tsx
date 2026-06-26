"use client";

import { FormEvent, useMemo, useState, useEffect } from "react";

type Status = "idle" | "loading" | "success" | "error";

const apiBase = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8013";

const maskPhone = (value: string) => {
  const digits = value.replace(/\D/g, "").replace(/^55/, "").slice(0, 11);
  if (digits.length <= 10) {
    return digits.replace(/^(\d{2})(\d)/, "+55 ($1) $2").replace(/(\d{4})(\d)/, "$1-$2");
  }

  return digits.replace(/^(\d{2})(\d)/, "+55 ($1) $2").replace(/(\d{5})(\d)/, "$1-$2");
};

const maskMoney = (value: string) => {
  const cents = value.replace(/\D/g, "").padStart(3, "0");
  return (Number(cents) / 100).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
};

export function QuoteForm() {
  const [status, setStatus] = useState<Status>("idle");
  const [message, setMessage] = useState("");
  const [whatsapp, setWhatsapp] = useState("");
  const [budget, setBudget] = useState("");
  const [destination, setDestination] = useState("");
  const endpoint = useMemo(() => `${apiBase.replace(/\/$/, "")}/api/v1/public/orcamentos`, []);

  useEffect(() => {
    if (typeof window !== "undefined") {
      const params = new URLSearchParams(window.location.search);
      const int = params.get("interesse");
      if (int) {
        setDestination(int);
      }
    }
  }, []);

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setStatus("loading");
    setMessage("");

    const formData = new FormData(event.currentTarget);
    const payload = Object.fromEntries(formData.entries());

    try {
      const response = await fetch(endpoint, {
        method: "POST",
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ ...payload, source: "site-next" }),
      });
      const data = await response.json();

      if (!response.ok || data.status === "error") {
        throw new Error(data.message || "Nao foi possivel enviar sua solicitacao.");
      }

      setStatus("success");
      setMessage(`Solicitacao enviada. Protocolo: ${data.data?.protocol ?? "em processamento"}.`);
      event.currentTarget.reset();
      setWhatsapp("");
      setBudget("");
    } catch (error) {
      setStatus("error");
      setMessage(error instanceof Error ? error.message : "Erro ao enviar solicitacao.");
    }
  }

  return (
    <form onSubmit={submit} className="grid w-full min-w-0 max-w-full gap-3 rounded-lg bg-white p-4 shadow-xl shadow-slate-200/70 sm:p-5 dark:bg-slate-900 dark:shadow-none">
      <div className="grid min-w-0 gap-3 md:grid-cols-2">
        <input className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" name="name" placeholder="Nome completo" required />
        <input className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" name="email" type="email" placeholder="E-mail" />
        <input
          className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
          name="whatsapp"
          placeholder="WhatsApp"
          value={whatsapp}
          onChange={(event) => setWhatsapp(maskPhone(event.target.value))}
          required
        />
        <input 
          className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" 
          name="destination" 
          placeholder="Destino desejado" 
          value={destination}
          onChange={(e) => setDestination(e.target.value)}
          required 
        />
        <input className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" name="start_date" type="date" aria-label="Data de inicio" />
        <input className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" name="end_date" type="date" aria-label="Data de retorno" />
        <input className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" name="travelers" type="number" min="1" placeholder="Viajantes" />
        <input
          className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
          name="budget"
          placeholder="Investimento previsto"
          value={budget}
          onChange={(event) => setBudget(maskMoney(event.target.value))}
        />
      </div>
      <textarea className="min-h-28 min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" name="message" placeholder="Conte sobre datas, viajantes e preferencias" />
      <button className="rounded-md bg-[#0f766e] px-5 py-3 font-bold text-white disabled:opacity-70" disabled={status === "loading"} type="submit">
        {status === "loading" ? "Enviando..." : "Enviar solicitacao"}
      </button>
      {message ? (
        <p className={`rounded-md px-4 py-3 text-sm ${status === "success" ? "bg-emerald-50 text-emerald-900" : "bg-red-50 text-red-900"}`}>
          {message}
        </p>
      ) : null}
    </form>
  );
}
