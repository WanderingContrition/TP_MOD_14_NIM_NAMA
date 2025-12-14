const filmRepository = require("../repositories/filmRepository");

const getAllFilms = async () => {
  return await filmRepository.findAll();
};

const createFilm = async (data) => {
  if (!data.nama) throw new Error("Nama film wajib diisi");
  return await filmRepository.create(data);
};

const updateFilm = async (id, data) => {
  return await filmRepository.update(id, data);
};

const deleteFilm = async (id) => {
  return await filmRepository.remove(id);
};

module.exports = { getAllFilms, createFilm, updateFilm, deleteFilm };
