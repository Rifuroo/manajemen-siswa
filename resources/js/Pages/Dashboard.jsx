import React, { useEffect, useState } from "react";
import {
  PieChart, Pie, Cell,
  BarChart, Bar, XAxis, YAxis, Tooltip, Legend, LabelList
} from "recharts";
import { Card, CardContent } from "@/components/ui/card";

const COLORS = ["#0088FE", "#FF8042", "#00C49F", "#FFBB28", "#FF6666", "#A28CF0", "#FF99CC", "#66CC99"];
const GENDER_COLORS = {
  "Laki-laki": "#3498db",
  "Perempuan": "#e91e63"
};

export default function Dashboard() {
  const [genderData, setGenderData] = useState([]);
  const [jurusanData, setJurusanData] = useState([]);
  const [cityData, setCityData] = useState([]);
  const [birthYearData, setBirthYearData] = useState([]);
  const [countL, setCountL] = useState(0);
  const [countP, setCountP] = useState(0);

  useEffect(() => {
    fetch("http://127.0.0.1:8000/api/siswa")
      .then(res => res.json())
      .then(data => {
        const gender = { L: 0, P: 0 };
        const cities = {};
        const jurusan = {};
        const years = {};

        data.forEach(siswa => {
          // Hitung gender
          if (siswa.jenis_kelamin === "L") gender.L++;
          else if (siswa.jenis_kelamin === "P") gender.P++;

          // Hitung jurusan
          const jurusanName = siswa.jurusan?.nama_jurusan || "Tidak diketahui";
          jurusan[jurusanName] = (jurusan[jurusanName] || 0) + 1;

          // Hitung kota
          const cityName = siswa.kota?.nama_kota || "Tidak diketahui";
          cities[cityName] = (cities[cityName] || 0) + 1;

          // Hitung tahun lahir
          const year = new Date(siswa.tanggal_lahir).getFullYear();
          years[year] = (years[year] || 0) + 1;
        });

        setCountL(gender.L);
        setCountP(gender.P);

        setGenderData([
          { name: "Laki-laki", value: gender.L },
          { name: "Perempuan", value: gender.P },
        ]);

        setJurusanData(
          Object.entries(jurusan).map(([name, value]) => ({
            name,
            value
          }))
        );

        setCityData(
          Object.entries(cities).map(([k, v]) => ({ kota: k, jumlah: v }))
        );

        setBirthYearData(
          Object.entries(years).map(([k, v]) => ({ year: k, jumlah: v }))
        );
      });
  }, []);

  return (
    <div className="p-4 space-y-6">
      {/* Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        <Card className="bg-blue-100 border-blue-300">
          <CardContent className="py-4">
            <h3 className="text-lg font-semibold">👥 Total Siswa</h3>
            <p className="text-xl font-bold">{countL + countP}</p>
          </CardContent>
        </Card>
        <Card className="bg-blue-50 border-blue-200">
          <CardContent className="py-4">
            <h3 className="text-lg font-semibold">👦 Siswa Laki-laki</h3>
            <p className="text-xl font-bold">{countL}</p>
          </CardContent>
        </Card>
        <Card className="bg-pink-50 border-pink-200">
          <CardContent className="py-4">
            <h3 className="text-lg font-semibold">👧 Siswi Perempuan</h3>
            <p className="text-xl font-bold">{countP}</p>
          </CardContent>
        </Card>
      </div>

      {/* Charts */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* Pie Chart Gender */}
        <Card className="bg-white border-gray-200">
          <CardContent className="pt-4">
            <h2 className="text-lg font-semibold mb-4 flex items-center gap-2">
              📊 <span>Jenis Kelamin</span>
            </h2>
            <PieChart width={300} height={250}>
              <Pie
                data={genderData}
                cx="50%"
                cy="50%"
                outerRadius={80}
                dataKey="value"
                label={({ name, value }) => `${name}: ${value}`}
              >
                {genderData.map((entry, i) => (
                  <Cell key={i} fill={GENDER_COLORS[entry.name]} />
                ))}
              </Pie>
              <Tooltip />
              <Legend verticalAlign="bottom" height={36} />
            </PieChart>
          </CardContent>
        </Card>

        {/* Pie Chart Jurusan */}
        <Card className="bg-white border-gray-200">
          <CardContent className="pt-4">
            <h2 className="text-lg font-semibold mb-4 flex items-center gap-2">
              🎓 <span>Jurusan</span>
            </h2>
            <PieChart width={300} height={250}>
              <Pie
                data={jurusanData}
                cx="50%"
                cy="50%"
                outerRadius={80}
                dataKey="value"
                label={({ name, value }) => `${name}: ${value}`}
              >
                {jurusanData.map((entry, i) => (
                  <Cell key={i} fill={COLORS[i % COLORS.length]} />
                ))}
              </Pie>
              <Tooltip />
              <Legend verticalAlign="bottom" height={36} />
            </PieChart>
          </CardContent>
        </Card>

        {/* Bar Chart Kota */}
        <Card className="bg-white border-gray-200">
          <CardContent className="pt-4">
            <h2 className="text-lg font-semibold mb-4 flex items-center gap-2">
              🏙️ <span>Asal Kota</span>
            </h2>
            <BarChart width={300} height={40 * cityData.length} data={cityData} layout="vertical" margin={{ left: 60 }}>
              <XAxis type="number" />
              <YAxis type="category" dataKey="kota" />
              <Tooltip />
              <Bar dataKey="jumlah" radius={[0, 6, 6, 0]}>
                {cityData.map((_, i) => (
                  <Cell key={i} fill={COLORS[i % COLORS.length]} />
                ))}
                <LabelList dataKey="jumlah" position="right" fill="#333" />
              </Bar>
            </BarChart>
          </CardContent>
        </Card>

        {/* Bar Chart Tahun Lahir */}
        <Card className="bg-white border-gray-200">
          <CardContent className="pt-4">
            <h2 className="text-lg font-semibold mb-4 flex items-center gap-2">
              🎂 <span>Tahun Lahir</span>
            </h2>
            <BarChart width={300} height={250} data={birthYearData} margin={{ left: 20 }}>
              <XAxis dataKey="year" />
              <YAxis />
              <Tooltip />
              <Bar dataKey="jumlah" fill="#8884d8" radius={[4, 4, 0, 0]}>
                <LabelList dataKey="jumlah" position="top" fill="#333" />
              </Bar>
            </BarChart>
          </CardContent>
        </Card>
      </div>
    </div>
  );
}