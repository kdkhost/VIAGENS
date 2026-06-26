"use client";

import { FormEvent, useMemo, useState } from "react";

type Status = "idle" | "loading" | "success" | "error";

const apiBase = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8013";

const maskPhone = (value: string) => {
  const digits = value.replace(/\D/g, "").replace(/^55/, "").slice(0, 11);
  if (digits.length <= 10) {
    return digits.replace(/^(\d{2})(\d)/, "+55 ($1) $2").replace(/(\d{4})(\d)/, "$1-$2");
  }

  return digits.replace(/^(\d{2})(\d)/, "+55 ($1) $2").replace(/(\d{5})(\d)/, "$1-$2");
};

export function ContactForm() {
  const [status, setStatus] = useState<Status>("idle");
  const [message, setMessage] = useState("");
  const [whatsapp, setWhatsapp] = useState("");
  const endpoint = useMemo(() => `${apiBase.replace(/\/$/, "")}/api/v1/public/formularios/contato`, []);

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
        body: JSON.stringify({ ...payload, origin: "site-next" }),
      });
      const data = await response.json();

      if (!response.ok || data.status === "error") {
        throw new Error(data.message || "Nao foi possivel enviar seu contato.");
      }

      setStatus("success");
      setMessage(`Contato enviado. Seu protocolo de atendimento: ${data.data?.protocol ?? "em processamento"}.`);
      event.currentTarget.reset();
      setWhatsapp("");
    } catch (error) {
      setStatus("error");
      setMessage(error instanceof Error ? error.message : "Erro ao enviar contato.");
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
        <input className="min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" name="subject" placeholder="Assunto do contato" required />
      </div>
      <textarea className="min-h-28 min-w-0 rounded-md border px-4 py-3 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" name="message" placeholder="Como podemos ajudar?" required />
      <button className="rounded-md bg-[#0f766e] px-5 py-3 font-bold text-white disabled:opacity-70" disabled={status === "loading"} type="submit">
        {status === "loading" ? "Enviando..." : "Enviar mensagem"}
      </button>
      {message ? (
        <p className={`rounded-md px-4 py-3 text-sm ${status === "success" ? "bg-emerald-50 text-emerald-900" : "bg-red-50 text-red-900"}`}>
          {message}
        </p>
      ) : null}
    </form>
  );
}
