const db = require("../config/database");

const findAll = () => {
  return new Promise((resolve, reject) => {
    db.query("SELECT * FROM films ORDER BY createdAt DESC", (err, results) => {
      if (err) reject(err);
      resolve(results);
    });
  });
};

const create = (film) => {
  return new Promise((resolve, reject) => {
    db.query("INSERT INTO films SET ?", film, (err, result) => {
      if (err) reject(err);
      resolve(result);
    });
  });
};

const update = (id, film) => {
  return new Promise((resolve, reject) => {
    db.query("UPDATE films SET ? WHERE id = ?", [film, id], (err) => {
      if (err) reject(err);
      resolve();
    });
  });
};

const remove = (id) => {
  return new Promise((resolve, reject) => {
    db.query("DELETE FROM films WHERE id = ?", id, (err) => {
      if (err) reject(err);
      resolve();
    });
  });
};

module.exports = { findAll, create, update, remove };
