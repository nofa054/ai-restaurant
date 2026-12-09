import Image from "next/image";

export const instant = false;

type Restaurant = {
  id: number;
  name: string;
  restaurant_name: string | null;
};

async function getApiData() {
  const baseUrl = process.env.API_BASE_URL ?? "http://127.0.0.1:3000";

  const [healthResponse, restaurantsResponse] = await Promise.all([
    fetch(`${baseUrl}/api/health`, { cache: "no-store" }),
    fetch(`${baseUrl}/api/restaurants`, { cache: "no-store" }),
  ]);

  if (!healthResponse.ok || !restaurantsResponse.ok) {
    throw new Error("Laravel API tidak dapat dijangkau");
  }

  const health = await healthResponse.json();
  const restaurantsPayload = await restaurantsResponse.json();

  return {
    health,
    restaurants: (restaurantsPayload.data ?? []) as Restaurant[],
  };
}

export default async function Home() {
  let health;
  let restaurants: Restaurant[] = [];
  let error = "";

  try {
    const data = await getApiData();
    health = data.health;
    restaurants = data.restaurants;
  } catch (reason) {
    error = reason instanceof Error ? reason.message : "Koneksi gagal";
  }

  return (
    <main className="mx-auto min-h-screen w-full max-w-5xl px-6 py-16">
      <div className="mb-10">
        <p className="mb-3 text-sm font-semibold uppercase tracking-[0.24em] text-emerald-700">
          Laravel × Next.js
        </p>
        <h1 className="text-4xl font-bold tracking-tight text-zinc-950">
          AI Restaurant
        </h1>
        <p className="mt-3 max-w-2xl text-zinc-600">
          Frontend React/Next.js terhubung ke backend Laravel.
        </p>
      </div>

      {error ? (
        <section className="rounded-2xl border border-red-200 bg-red-50 p-6 text-red-800">
          <h2 className="font-bold">Backend belum terhubung</h2>
          <p className="mt-2 text-sm">{error}</p>
          <p className="mt-2 text-sm">Jalankan: <code>php artisan serve</code></p>
        </section>
      ) : (
        <>
          <section className="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
            <div className="flex items-center gap-3">
              <span className="h-3 w-3 rounded-full bg-emerald-500" />
              <h2 className="font-bold text-emerald-900">Laravel API aktif</h2>
            </div>
            <p className="mt-2 text-sm text-emerald-800">
              Layanan: {health.service} · Pembaruan: {health.timestamp}
            </p>
          </section>

          <section className="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
            <h2 className="text-xl font-bold text-zinc-950">Restoran terdaftar</h2>
            {restaurants.length === 0 ? (
              <p className="mt-4 text-zinc-500">Belum ada data restoran.</p>
            ) : (
              <div className="mt-5 grid gap-3 sm:grid-cols-2">
                {restaurants.map((restaurant) => (
                  <article key={restaurant.id} className="rounded-xl border border-zinc-200 p-4">
                    <h3 className="font-semibold text-zinc-950">
                      {restaurant.restaurant_name ?? restaurant.name}
                    </h3>
                    <p className="mt-1 text-sm text-zinc-500">Pemilik: {restaurant.name}</p>
                  </article>
                ))}
              </div>
            )}
          </section>
        </>
      )}
    </main>
  );
}
