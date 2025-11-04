export default class ServiceCategory{
    constructor(id = null, name = null){
        this.id = id;
        this.name = name;
        this.entity = 'servive_categories';
    }

    getId(){return this.id}
    setId(id){this.id = id}

    getName(){return this.name}
    setName(){return this.name}

    
}