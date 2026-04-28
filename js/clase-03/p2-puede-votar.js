let edad = Number(process.argv[2]);
if (edad >= 18) {
    console.log("Puede votar");
} else {
    console.log("No puede votar");
}